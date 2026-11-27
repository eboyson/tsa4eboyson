<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::insert([
            ['title'=>'Prepare sales report','description'=>'Compile this week\'s sales summary.','due_date'=>now()->addDays(2)->toDateString(),'priority'=>'high','status'=>'pending','is_archived'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['title'=>'Review customer requests','description'=>'Check and respond to pending requests.','due_date'=>now()->addDays(4)->toDateString(),'priority'=>'medium','status'=>'pending','is_archived'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['title'=>'Update product list','description'=>'Verify current product information.','due_date'=>now()->subDay()->toDateString(),'priority'=>'low','status'=>'done','is_archived'=>false,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
