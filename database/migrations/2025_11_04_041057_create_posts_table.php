<?php

public function up(): void
{
    Schema::create('authors', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('nim');
        $table->text('bio');
        $table->string('image')->nullable();
        $table->timestamps();
    });
}
