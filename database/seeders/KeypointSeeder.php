<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Solution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KeypointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $directory = base_path('keypoints');

        if (!File::exists($directory)) {
            $this->command->error("Directory $directory does not exist.");
            return;
        }

        $files = File::files($directory);

        foreach ($files as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }

            $content = File::get($file->getPathname());
            $this->parseAndStore($content);
        }
    }

    /**
     * Parses the Markdown content and stores keypoints in the database.
     *
     * @param string $content
     * @return void
     */
    private function parseAndStore(string $content): void
    {
        // Check for "Add these point in all [solution] solutions plans"
        $isGeneric = preg_match('/Add these point in all\s+(.*)\s+solutions plans/i', $content, $genMatches);

        // Split by lines and filter empty lines
        $lines = explode("\n", $content);
        $currentPlanName = null;
        $currentKeypoints = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }

            // Check if it's a "Key Features" header - skip it
            if (Str::lower($line) === 'key features') {
                continue;
            }

            // Skip the metadata instruction line if we're parsing specific plans
            if (Str::contains(Str::lower($line), 'add these point in all')) {
                continue;
            }

            // Check if it's a list item (starts with a number and a dot)
            if (preg_match('/^\d+\.\s*(.*)/', $line, $matches)) {
                if ($currentPlanName || $isGeneric) {
                    $currentKeypoints[] = trim($matches[1]);
                }
                continue;
            }

            // If it's not a list item and not a header, it's likely a new Plan Name
            if ($currentPlanName && !empty($currentKeypoints)) {
                $this->updatePlan($currentPlanName, $currentKeypoints);
            }

            // Start a new plan
            $currentPlanName = $line;
            if (!$isGeneric) {
                $currentKeypoints = [];
            }
        }

        // Save the last plan (if not generic)
        if (!$isGeneric && $currentPlanName && !empty($currentKeypoints)) {
            $this->updatePlan($currentPlanName, $currentKeypoints);
        }

        // If generic, apply the collected points to all plans in the specified solution
        if ($isGeneric) {
            $solutionName = trim($genMatches[1]);
            $this->updateSolutionPlans($solutionName, $currentKeypoints);
        }
    }

    /**
     * Updates all plans in a specific solution with common keypoints.
     *
     * @param string $solutionName
     * @param array $keypoints
     * @return void
     */
    private function updateSolutionPlans(string $solutionName, array $keypoints): void
    {
        // Clean up solution name (e.g., "retirement" or "wealth")
        $solutionName = Str::title(trim(str_ireplace('solutions', '', $solutionName)));

        $solution = Solution::where('name', 'LIKE', $solutionName)->first();

        // Fallback for slugs or partial matches
        if (!$solution) {
            $solution = Solution::get()->first(function ($s) use ($solutionName) {
                return Str::contains(Str::lower($s->name), Str::lower($solutionName)) ||
                       Str::contains($s->slug, Str::lower($solutionName));
            });
        }

        if ($solution) {
            $plans = Plan::where('solution_id', $solution->id)->get();
            foreach ($plans as $plan) {
                $plan->update([
                    'key_points' => implode("\n", $keypoints)
                ]);
            }
            $this->command->info("Updated " . $plans->count() . " plans for solution: " . $solution->name);
        } else {
            $this->command->warn("Solution not found: " . $solutionName);
        }
    }

    /**
     * Updates the plan in the database.
     *
     * @param string $name
     * @param array $keypoints
     * @return void
     */
    private function updatePlan(string $name, array $keypoints): void
    {
        // Try exact match first
        $plan = Plan::where('name', $name)->first();

        // If not found, try case-insensitive and handle "TATA AIA" vs "Tata AIA"
        if (!$plan) {
            $nameNorm = Str::lower($name);
            $plan = Plan::get()->first(function ($p) use ($nameNorm) {
                return Str::lower($p->name) === $nameNorm;
            });
        }

        // If still not found, try replacing "Tata AIA" with "TATA AIA" and vice versa
        if (!$plan) {
            $altName = str_replace(['Tata AIA', 'tata aia'], 'TATA AIA', $name);
            $plan = Plan::where('name', 'LIKE', $altName)->first();
        }

        if ($plan) {
            $plan->update([
                'key_points' => implode("\n", $keypoints)
            ]);
            $this->command->info("Updated plan: " . $plan->name);
        } else {
            $this->command->warn("Plan not found: " . $name);
        }
    }
}
