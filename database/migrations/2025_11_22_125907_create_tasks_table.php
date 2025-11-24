<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up()
	{
		Schema::create('tasks', function (Blueprint $table) {
			$table->id();
			$table->string('title', 255);
			$table->text('description')->nullable();
			$table->foreignId('project_id')->constrained()->onDelete('cascade');
			$table->foreignId('status_id')->constrained('task_statuses')->onDelete('cascade');
			$table->foreignId('user_id')->constrained()->onDelete('cascade');
			$table->softDeletes();
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::dropIfExists('tasks');
	}
};
