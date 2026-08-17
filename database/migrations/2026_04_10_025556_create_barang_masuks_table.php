<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('barang_masuk', function (Blueprint $table) {

            if (!Schema::hasColumn('barang_masuk', 'sisa_stok')) {
                $table->integer('sisa_stok')->default(0)->after('jumlah');
            }

            if (!Schema::hasColumn('barang_masuk', 'supplier')) {
                $table->string('supplier')->nullable()->after('total_harga');
            }

            if (!Schema::hasColumn('barang_masuk', 'harga_beli')) {
                $table->decimal('harga_beli',15,2)->default(0)->after('satuan');
            }

            if (!Schema::hasColumn('barang_masuk', 'tanggal_masuk')) {
                $table->date('tanggal_masuk')->after('supplier');
            }
        });
    }

    public function down()
    {
        Schema::table('barang_masuk', function (Blueprint $table) {

            $table->dropColumn([
                'sisa_stok',
                'supplier',
                'harga_beli',
                'tanggal_masuk'
            ]);

        });
    }
};