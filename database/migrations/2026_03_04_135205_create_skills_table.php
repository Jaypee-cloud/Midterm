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
    Schema::create('skills', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // e.g., "Programming Languages" [cite: 299]
        $table->string('category'); // e.g., "Technical", "Soft", or "Personal" [cite: 297, 315]
        $table->text('description')->nullable(); // e.g., "C++, Java, PHP, JavaScript" [cite: 300]
        $table->integer('level')->default(100); 
        $table->timestamps();
    });
}

    /**

     * Reverse the migrations.

     */

    public function down(): void

    {

        Schema::dropIfExists('skills');

    }

};