<?php

namespace Database\Seeders;

use App\Models\Solution;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SolutionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Health' => [
                'Health'
            ],
            'Protection' => [
                'TATA AIA Sampoorna Raksha Promise',
                'TATA AIA Sampoorna Raksha Promise POS',
                'TATA AIA Shubh Family Protect',
                'TATA AIA Shubh Rakshak',
                'TATA AIA Shubh Shakti',
                'TATA AIA Maha Raksha Supreme Select',
                'TATA AIA Shubh Shakti Select',
                'TATA AIA Shubh Rakshak Select',
                'TATA AIA Life Insurance Saral Jeevan Bima',
            ],
            'Savings' => [
                'TATA AIA Life Insurance Fortune Guarantee Plus',
                'TATA AIA Life Insurance Fortune Guarantee Plus POS',
                'TATA AIA Life Insurance Smart Income Plus',
                'TATA AIA Life Guaranteed Return Insurance Plan',
                'TATA AIA Life Guaranteed Return Insurance Plan POS',
                'TATA AIA Fortune Guarantee Supreme',
                'TATA AIA Life Insurance Smart Value Income Plan',
                'TATA AIA Fortune Guarantee Secure',
                'TATA AIA Fortune Guarantee Secure POS',
                'TATA AIA Life Insurance Diamond Savings Plan',
                'TATA AIA Life Insurance Diamond Savings Plan Plus',
                'TATA AIA Life Insurance Fortune Guarantee',
                'TATA AIA Life Insurance Value Income Plan',
                'TATA AIA Shubh Flexi Income Plan',
            ],
            'Retirement' => [
                'TATA AIA Shubh Flexi Pension Plan',
                'TATA AIA Life Insurance Fortune Guarantee Pension',
                'TATA AIA Life Insurance Saral Pension',
                'TATA AIA Life Insurance Smart Annuity Plan',
                'TATA AIA Fortune Guarantee Retirement Ready',
                'TATA AIA Premier Pension Secure',
            ],
            'Wealth' => [
                'TATA AIA Param Raksha',
                'TATA AIA Smart SIP',
                'TATA AIA Smart Fortune Plus',
                'TATA AIA Life Insurance Wealth Pro',
                'TATA AIA Life Insurance Fortune Pro',
                'TATA AIA Life Insurance Fortune Maxima',
                'TATA AIA Life Insurance Wealth Maxima',
                'TATA AIA Premier SIP',
                'TATA AIA Life Insurance Smart Sampoorna Raksha Plus',
            ],
            'Shubh' => [
                'TATA AIA Life Shubh Solution',
                'TATA AIA Shubh Health Plus',
                'TATA AIA Shubh Health Pro',
                'TATA AIA Shubh Maha Life',
                'TATA AIA Shubh Maha Flexi',
            ]
        ];

        foreach ($data as $solutionName => $plans) {
            $solution = Solution::updateOrCreate(
                ['name' => $solutionName],
                ['slug' => Str::slug($solutionName)]
            );

            foreach ($plans as $planName) {
                Plan::updateOrCreate(
                    ['solution_id' => $solution->id, 'name' => $planName],
                    []
                );
            }
        }
    }
}
