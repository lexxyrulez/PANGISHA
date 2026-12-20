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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('type', 20);
            $table->string('region', 60)->index();
            $table->string('district', 60)->index();
            $table->string('ward', 80)->nullable();
            $table->string('street', 120)->nullable();
            $table->string('landmark', 160)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('type', 20);
            $table->unsignedTinyInteger('bedrooms')->default(1);
            $table->unsignedInteger('rent_amount');
            $table->unsignedTinyInteger('months_upfront')->default(1);
            $table->json('features')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_listed')->default(true);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('phone', 20);
            $table->string('id_number', 40)->nullable();
            $table->string('occupation', 80)->nullable();
            $table->date('starts_on');
            $table->date('ended_on')->nullable();
            $table->unsignedInteger('rent_amount');
            $table->unsignedInteger('deposit')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->unsignedTinyInteger('months');
            $table->date('paid_on')->index();
            $table->string('method', 20);
            $table->string('reference', 60)->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 20);
            $table->string('title', 120);
            $table->unsignedInteger('amount');
            $table->date('spent_on')->index();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 120);
            $table->text('details')->nullable();
            $table->string('status', 12)->default('pending');
            $table->date('reported_on');
            $table->date('done_on')->nullable();
            $table->unsignedInteger('cost')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_jobs');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('photos');
        Schema::dropIfExists('units');
        Schema::dropIfExists('properties');
    }
};
