<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('office_data', function (Blueprint $table) {
            $table->id();
            $table->string('building', 100);
            $table->integer('floor')->nullable();
            $table->string('office', 50)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('employee_name', 100);
            $table->string('device_type', 255);
            $table->text('ports_list');
            $table->text('port_types_list');
            $table->string('active_port', 50)->nullable();
            $table->text('active_ports_list')->nullable();
            $table->text('inactive_ports_list')->nullable();
            $table->boolean('has_phone')->default(false);
            $table->string('phone_port', 50)->nullable();
            $table->string('phone_id', 50)->nullable();
            $table->string('phone_port_type', 10)->nullable();
            $table->boolean('has_printer')->default(false);
            $table->string('printer_type', 100)->nullable();
            $table->string('printer_port', 50)->nullable();
            $table->string('employee_id', 50);
            $table->string('mac_address', 17)->nullable();
            $table->string('entered_by', 100);
            $table->string('entered_by_username', 50);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            $table->index('building');
            $table->index('office');
            $table->index('entered_by_username');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_data');
    }
};
