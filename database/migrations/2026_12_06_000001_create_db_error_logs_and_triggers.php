<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menggunakan ENGINE=MyISAM pada tabel `db_error_logs` agar pencatatan error
     * bersifat non-transactional (autonomous logging). Ketika trigger BEFORE INSERT /
     * BEFORE UPDATE / BEFORE DELETE mendeteksi pelanggaran integritas data lalu
     * mengeksekusi SIGNAL SQLSTATE '45000', transaksi pada tabel utama (InnoDB)
     * dibatalkan (rollback), tetapi baris log error pada `db_error_logs` tetap tersimpan.
     */
    public function up(): void
    {
        Schema::create('db_error_logs', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->id();
            $table->string('source', 30)->default('DB_TRIGGER')->index();
            $table->string('trigger_name', 100)->nullable()->index();
            $table->string('table_name', 64)->index();
            $table->string('operation', 30)->index();
            $table->string('sqlstate_code', 10)->default('45000');
            $table->unsignedInteger('mysql_errno')->nullable();
            $table->enum('severity', ['WARNING', 'ERROR', 'CRITICAL'])->default('ERROR')->index();
            $table->text('error_message');
            $table->string('record_identifier', 100)->nullable();
            $table->longText('payload_snapshot')->nullable();
            $table->string('db_user', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $this->dropTriggers();

        // 1. Trigger BEFORE INSERT pada tabel `orders`
        DB::unprepared("
            CREATE TRIGGER `trg_orders_before_insert_guard`
            BEFORE INSERT ON `orders`
            FOR EACH ROW
            BEGIN
                IF NEW.estimated_total < 0 OR (NEW.final_total IS NOT NULL AND NEW.final_total < 0) THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_orders_before_insert_guard',
                        'orders',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'ERROR',
                        'Nilai estimated_total atau final_total pesanan tidak boleh bernilai negatif.',
                        NEW.order_number,
                        JSON_OBJECT(
                            'order_number', NEW.order_number,
                            'customer_name', NEW.customer_name,
                            'estimated_total', NEW.estimated_total,
                            'final_total', NEW.final_total,
                            'status', NEW.status
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [orders]: Nilai estimasi atau total harga pesanan tidak boleh negatif.';
                END IF;

                IF NEW.status = 'CANCELLED' AND (NEW.cancellation_reason IS NULL OR TRIM(NEW.cancellation_reason) = '') THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_orders_before_insert_guard',
                        'orders',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'WARNING',
                        'Pesanan berstatus CANCELLED wajib menyertakan alasan pembatalan (cancellation_reason).',
                        NEW.order_number,
                        JSON_OBJECT(
                            'order_number', NEW.order_number,
                            'status', NEW.status,
                            'cancellation_reason', NEW.cancellation_reason
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [orders]: Pesanan berstatus CANCELLED wajib memiliki alasan pembatalan.';
                END IF;
            END
        ");

        // 2. Trigger BEFORE UPDATE pada tabel `orders`
        DB::unprepared("
            CREATE TRIGGER `trg_orders_before_update_guard`
            BEFORE UPDATE ON `orders`
            FOR EACH ROW
            BEGIN
                IF NEW.estimated_total < 0 OR (NEW.final_total IS NOT NULL AND NEW.final_total < 0) THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_orders_before_update_guard',
                        'orders',
                        'BEFORE UPDATE',
                        '45000',
                        1644,
                        'ERROR',
                        'Perubahan nilai estimated_total atau final_total pesanan tidak boleh negatif.',
                        OLD.order_number,
                        JSON_OBJECT(
                            'order_number', OLD.order_number,
                            'old_estimated_total', OLD.estimated_total,
                            'new_estimated_total', NEW.estimated_total,
                            'old_final_total', OLD.final_total,
                            'new_final_total', NEW.final_total
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [orders]: Perubahan harga pesanan tidak boleh bernilai negatif.';
                END IF;

                IF OLD.status = 'COMPLETED' AND NEW.status = 'CANCELLED' THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_orders_before_update_guard',
                        'orders',
                        'BEFORE UPDATE',
                        '45000',
                        1644,
                        'CRITICAL',
                        'Transisi status ilegal: pesanan yang sudah COMPLETED tidak dapat diubah menjadi CANCELLED.',
                        OLD.order_number,
                        JSON_OBJECT(
                            'order_id', OLD.id,
                            'order_number', OLD.order_number,
                            'old_status', OLD.status,
                            'attempted_status', NEW.status
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [orders]: Pesanan yang telah selesai (COMPLETED) tidak dapat dibatalkan.';
                END IF;
            END
        ");

        // 3. Trigger BEFORE INSERT pada tabel `order_items`
        DB::unprepared("
            CREATE TRIGGER `trg_order_items_before_insert_guard`
            BEFORE INSERT ON `order_items`
            FOR EACH ROW
            BEGIN
                IF NEW.quantity <= 0 OR NEW.unit_price < 0 OR NEW.subtotal < 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_order_items_before_insert_guard',
                        'order_items',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'ERROR',
                        'Item pesanan tidak valid: kuantitas wajib minimal 1 serta harga satuan dan subtotal tidak boleh negatif.',
                        CAST(NEW.order_id AS CHAR),
                        JSON_OBJECT(
                            'order_id', NEW.order_id,
                            'item_type', NEW.item_type,
                            'item_id', NEW.item_id,
                            'item_name', NEW.item_name,
                            'quantity', NEW.quantity,
                            'unit_price', NEW.unit_price,
                            'subtotal', NEW.subtotal
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [order_items]: Kuantitas item wajib >= 1 dan nominal harga tidak boleh negatif.';
                END IF;
            END
        ");

        // 4. Trigger BEFORE INSERT pada tabel `payments`
        DB::unprepared("
            CREATE TRIGGER `trg_payments_before_insert_guard`
            BEFORE INSERT ON `payments`
            FOR EACH ROW
            BEGIN
                IF NEW.amount <= 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_payments_before_insert_guard',
                        'payments',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'CRITICAL',
                        'Nominal pembayaran masuk tidak valid: amount wajib lebih besar dari Rp 0.',
                        NEW.payment_number,
                        JSON_OBJECT(
                            'payment_number', NEW.payment_number,
                            'order_id', NEW.order_id,
                            'amount', NEW.amount,
                            'payment_method', NEW.payment_method,
                            'payment_date', NEW.payment_date
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [payments]: Nominal pembayaran wajib lebih besar dari Rp 0.';
                END IF;
            END
        ");

        // 5. Trigger BEFORE INSERT pada tabel `journal_entry_lines`
        DB::unprepared("
            CREATE TRIGGER `trg_journal_lines_before_insert_guard`
            BEFORE INSERT ON `journal_entry_lines`
            FOR EACH ROW
            BEGIN
                DECLARE v_account_active TINYINT(1) DEFAULT NULL;

                IF NEW.amount <= 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_journal_lines_before_insert_guard',
                        'journal_entry_lines',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'CRITICAL',
                        'Baris jurnal akuntansi tidak valid: amount debit/kredit wajib lebih besar dari Rp 0.',
                        CAST(NEW.journal_entry_id AS CHAR),
                        JSON_OBJECT(
                            'journal_entry_id', NEW.journal_entry_id,
                            'account_id', NEW.account_id,
                            'type', NEW.type,
                            'amount', NEW.amount
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [journal_entry_lines]: Nominal baris jurnal wajib lebih besar dari Rp 0.';
                END IF;

                SELECT `is_active` INTO v_account_active
                FROM `accounts`
                WHERE `id` = NEW.account_id
                LIMIT 1;

                IF v_account_active IS NOT NULL AND v_account_active = 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_journal_lines_before_insert_guard',
                        'journal_entry_lines',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'ERROR',
                        'Gagal memposting baris jurnal: akun Chart of Accounts (COA) berstatus nonaktif.',
                        CAST(NEW.account_id AS CHAR),
                        JSON_OBJECT(
                            'journal_entry_id', NEW.journal_entry_id,
                            'account_id', NEW.account_id,
                            'type', NEW.type,
                            'amount', NEW.amount
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [journal_entry_lines]: Akun COA berstatus nonaktif dan tidak dapat menerima posting jurnal.';
                END IF;
            END
        ");

        // 6. Trigger BEFORE DELETE pada tabel `accounts`
        DB::unprepared("
            CREATE TRIGGER `trg_accounts_before_delete_guard`
            BEFORE DELETE ON `accounts`
            FOR EACH ROW
            BEGIN
                IF OLD.code IN ('1001', '1002', '4001', '4002')
                   OR EXISTS (SELECT 1 FROM `journal_entry_lines` WHERE `account_id` = OLD.id) THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_accounts_before_delete_guard',
                        'accounts',
                        'BEFORE DELETE',
                        '45000',
                        1644,
                        'CRITICAL',
                        'Penghapusan akun COA ditolak: akun inti sistem atau akun yang sudah memiliki histori transaksi jurnal.',
                        OLD.code,
                        JSON_OBJECT(
                            'account_id', OLD.id,
                            'code', OLD.code,
                            'name', OLD.name,
                            'type', OLD.type
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [accounts]: Akun COA inti atau akun yang memiliki histori jurnal tidak boleh dihapus.';
                END IF;
            END
        ");

        // 7. Trigger BEFORE INSERT pada tabel katalog `products` dan `snacks`
        DB::unprepared("
            CREATE TRIGGER `trg_products_before_insert_guard`
            BEFORE INSERT ON `products`
            FOR EACH ROW
            BEGIN
                IF NEW.estimated_price < 0 OR NEW.estimated_days <= 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_products_before_insert_guard',
                        'products',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'ERROR',
                        'Data produk handmade tidak valid: estimated_price negatif atau estimated_days <= 0.',
                        NEW.slug,
                        JSON_OBJECT(
                            'name', NEW.name,
                            'slug', NEW.slug,
                            'estimated_price', NEW.estimated_price,
                            'estimated_days', NEW.estimated_days
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [products]: Harga estimasi produk tidak boleh negatif dan estimasi hari wajib >= 1.';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER `trg_snacks_before_insert_guard`
            BEFORE INSERT ON `snacks`
            FOR EACH ROW
            BEGIN
                IF NEW.estimated_price < 0 OR NEW.min_quantity <= 0 THEN
                    INSERT INTO `db_error_logs` (
                        `source`, `trigger_name`, `table_name`, `operation`,
                        `sqlstate_code`, `mysql_errno`, `severity`, `error_message`,
                        `record_identifier`, `payload_snapshot`, `db_user`, `created_at`
                    ) VALUES (
                        'DB_TRIGGER',
                        'trg_snacks_before_insert_guard',
                        'snacks',
                        'BEFORE INSERT',
                        '45000',
                        1644,
                        'ERROR',
                        'Data snack catering tidak valid: estimated_price negatif atau min_quantity <= 0.',
                        NEW.slug,
                        JSON_OBJECT(
                            'name', NEW.name,
                            'slug', NEW.slug,
                            'estimated_price', NEW.estimated_price,
                            'min_quantity', NEW.min_quantity
                        ),
                        CURRENT_USER(),
                        NOW()
                    );

                    SIGNAL SQLSTATE '45000'
                        SET MYSQL_ERRNO = 1644,
                            MESSAGE_TEXT = 'DB_TRIGGER_ERROR [snacks]: Harga estimasi snack tidak boleh negatif dan kuantitas minimum wajib >= 1.';
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            $this->dropTriggers();
        }

        Schema::dropIfExists('db_error_logs');
    }

    /**
     * Drop all database error log triggers cleanly.
     */
    protected function dropTriggers(): void
    {
        $triggers = [
            'trg_orders_before_insert_guard',
            'trg_orders_before_update_guard',
            'trg_order_items_before_insert_guard',
            'trg_payments_before_insert_guard',
            'trg_journal_lines_before_insert_guard',
            'trg_accounts_before_delete_guard',
            'trg_products_before_insert_guard',
            'trg_snacks_before_insert_guard',
        ];

        foreach ($triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS `{$trigger}`");
        }
    }
};
