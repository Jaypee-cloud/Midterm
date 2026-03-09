<?php



use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;



return new class extends Migration {

    public function up(): void {

        Schema::create('profiles', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('title');

            $table->text('bio');

            $table->text('about')->nullable();

            $table->json('hobbies')->nullable();

            $table->json('education')->nullable();

            $table->json('achievements');

            $table->json('seminars')->nullable();

            $table->string('image')->nullable();

            $table->timestamps();

        });

    }



    public function down(): void {

        Schema::dropIfExists('profiles');

    }

};