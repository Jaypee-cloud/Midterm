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
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->string('phone');
        $table->string('personal_email'); // Added this
        $table->string('school_email');   // Added this
        $table->string('facebook');       // Added this
        $table->string('messenger');      // Added this
        $table->string('instagram');      // Added this
        $table->string('address')->nullable();
        $table->timestamps();
    });
}



    /**

     * Reverse the migrations.

     */

    public function down(): void

    {

        Schema::dropIfExists('contacts');

    }

};