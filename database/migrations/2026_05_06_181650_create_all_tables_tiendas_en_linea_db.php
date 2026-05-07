<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tablas principales
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->string('rol', 20)->default('cliente');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        Schema::create('cliente', function (Blueprint $table) {
            $table->string('ci', 20)->primary();
            $table->unsignedBigInteger('usuario_id')->unique();
            $table->string('nombres', 100);
            $table->string('ap_paterno', 100)->nullable();
            $table->string('ap_materno', 100)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('nro_telefono', 20)->nullable();
            $table->string('nro_celular', 20)->nullable();
            $table->timestamps();
            
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('categoria', function (Blueprint $table) {
            $table->id('cod_categoria');
            $table->string('nombre', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('marca', function (Blueprint $table) {
            $table->id('cod_marca');
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });

        Schema::create('industria', function (Blueprint $table) {
            $table->id('cod_industria');
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });

        Schema::create('talla', function (Blueprint $table) {
            $table->id('cod_talla');
            $table->string('nombre', 50)->unique();
            $table->timestamps();
        });

        Schema::create('color', function (Blueprint $table) {
            $table->id('cod_color');
            $table->string('nombre', 50)->unique();
            $table->string('codigo_hex', 7)->nullable();
            $table->timestamps();
        });

        Schema::create('genero', function (Blueprint $table) {
            $table->id('cod_genero');
            $table->string('nombre', 50)->unique();
            $table->timestamps();
        });

        Schema::create('producto', function (Blueprint $table) {
            $table->id('cod_producto');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
             $table->string('imagen', 255)->nullable(); 
            $table->decimal('precio', 10, 2);
            $table->decimal('costo', 10, 2)->default(0);
            $table->unsignedBigInteger('cod_categoria')->nullable();
            $table->unsignedBigInteger('cod_marca')->nullable();
            $table->unsignedBigInteger('cod_industria')->nullable();
            $table->unsignedBigInteger('cod_genero')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            
            $table->foreign('cod_categoria')->references('cod_categoria')->on('categoria');
            $table->foreign('cod_marca')->references('cod_marca')->on('marca');
            $table->foreign('cod_industria')->references('cod_industria')->on('industria');
            $table->foreign('cod_genero')->references('cod_genero')->on('genero');
        });

        Schema::create('producto_variante', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cod_producto');
            $table->unsignedBigInteger('cod_talla')->nullable();
            $table->unsignedBigInteger('cod_color')->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku', 100)->unique();
            $table->decimal('precio_extra', 10, 2)->default(0);
            $table->timestamps();
            
            $table->foreign('cod_producto')->references('cod_producto')->on('producto')->onDelete('cascade');
            $table->foreign('cod_talla')->references('cod_talla')->on('talla');
            $table->foreign('cod_color')->references('cod_color')->on('color');
            $table->unique(['cod_producto', 'cod_talla', 'cod_color'], 'producto_variante_unique');
        });

        Schema::create('sucursal', function (Blueprint $table) {
            $table->id('cod_sucursal');
            $table->string('nombre', 100);
            $table->text('direccion');
            $table->timestamps();
        });

        Schema::create('detalle_sucursal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cod_sucursal');
            $table->unsignedBigInteger('cod_producto_variante');
            $table->integer('stock')->default(0);
            $table->timestamps();
            
            $table->foreign('cod_sucursal')->references('cod_sucursal')->on('sucursal')->onDelete('cascade');
            $table->foreign('cod_producto_variante')->references('id')->on('producto_variante')->onDelete('cascade');
            $table->unique(['cod_sucursal', 'cod_producto_variante']);
        });

        Schema::create('carrito', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('session_id', 100)->nullable();
            $table->string('estado', 20)->default('activo');
            $table->timestamps();
            
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });

        Schema::create('carrito_detalle', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('carrito_id');
            $table->unsignedBigInteger('cod_producto_variante');
            $table->integer('cantidad');
            $table->decimal('precio', 10, 2);
            $table->timestamps();
            
            $table->foreign('carrito_id')->references('id')->on('carrito')->onDelete('cascade');
            $table->foreign('cod_producto_variante')->references('id')->on('producto_variante');
            $table->unique(['carrito_id', 'cod_producto_variante']);
        });

        Schema::create('venta', function (Blueprint $table) {
            $table->id('nro_venta');
            $table->string('ci_cliente', 20)->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->string('metodo_pago', 50)->nullable();
            $table->text('direccion_envio')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->timestamps();
            
            $table->foreign('ci_cliente')->references('ci')->on('cliente');
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });

        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nro_venta');
            $table->unsignedBigInteger('cod_producto_variante');
            $table->integer('cantidad');
            $table->decimal('precio', 10, 2);
            $table->timestamps();
            
            $table->foreign('nro_venta')->references('nro_venta')->on('venta')->onDelete('cascade');
            $table->foreign('cod_producto_variante')->references('id')->on('producto_variante');
        });

        Schema::create('historial_stock', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cod_producto_variante')->nullable();
            $table->integer('cambio')->nullable();
            $table->string('motivo', 50)->nullable();
            $table->timestamps();
            
            $table->foreign('cod_producto_variante')->references('id')->on('producto_variante');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_stock');
        Schema::dropIfExists('detalle_venta');
        Schema::dropIfExists('venta');
        Schema::dropIfExists('carrito_detalle');
        Schema::dropIfExists('carrito');
        Schema::dropIfExists('detalle_sucursal');
        Schema::dropIfExists('sucursal');
        Schema::dropIfExists('producto_variante');
        Schema::dropIfExists('producto');
        Schema::dropIfExists('genero');
        Schema::dropIfExists('color');
        Schema::dropIfExists('talla');
        Schema::dropIfExists('industria');
        Schema::dropIfExists('marca');
        Schema::dropIfExists('categoria');
        Schema::dropIfExists('cliente');
        Schema::dropIfExists('usuarios');
    }
};