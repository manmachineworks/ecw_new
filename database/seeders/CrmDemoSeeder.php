<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Branch;
use App\Models\City;
use App\Models\Customer;
use App\Models\FranchiseApplication;
use App\Models\Service;
use App\Models\Task;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CrmDemoSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::query()->updateOrCreate(
            ['code' => 'DELHI01'],
            [
                'name' => 'ECW Delhi Flagship',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'region' => 'North',
                'phone' => '9876543210',
                'email' => 'delhi@ecw.com',
                'address' => 'Rajouri Garden, New Delhi',
                'is_active' => true,
            ],
        );

        $secondBranch = Branch::query()->updateOrCreate(
            ['code' => 'PUNE01'],
            [
                'name' => 'ECW Pune Hub',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'region' => 'West',
                'phone' => '9876500000',
                'email' => 'pune@ecw.com',
                'address' => 'Baner, Pune',
                'is_active' => true,
            ],
        );

        foreach ([
            ['name' => 'Car Wash', 'slug' => 'car-wash', 'price' => 799, 'duration_minutes' => 45],
            ['name' => 'Ceramic Coating', 'slug' => 'ceramic-coating', 'price' => 8999, 'duration_minutes' => 180],
            ['name' => 'PPF Protection', 'slug' => 'ppf-protection', 'price' => 14999, 'duration_minutes' => 240],
            ['name' => 'Detailing', 'slug' => 'detailing', 'price' => 2999, 'duration_minutes' => 120],
        ] as $serviceData) {
            Service::query()->updateOrCreate(['slug' => $serviceData['slug']], $serviceData + [
                'description' => $serviceData['name'].' premium package',
                'is_active' => true,
            ]);
        }

        foreach ([
            ['start_time' => '09:00', 'end_time' => '10:00'],
            ['start_time' => '10:00', 'end_time' => '11:00'],
            ['start_time' => '11:00', 'end_time' => '12:00'],
            ['start_time' => '14:00', 'end_time' => '15:00'],
            ['start_time' => '16:00', 'end_time' => '17:00'],
        ] as $slotData) {
            TimeSlot::query()->updateOrCreate($slotData, [
                'capacity' => 4,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['name' => 'New Delhi', 'state' => 'Delhi', 'region' => 'North'],
            ['name' => 'Pune', 'state' => 'Maharashtra', 'region' => 'West'],
            ['name' => 'Bengaluru', 'state' => 'Karnataka', 'region' => 'South'],
        ] as $cityData) {
            City::query()->updateOrCreate(['name' => $cityData['name']], $cityData + ['is_active' => true]);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@ecw.com'],
            [
                'name' => 'CRM Admin',
                'phone' => '9999999991',
                'email_verified_at' => now(),
                'password' => Hash::make('Password@123'),
                'is_admin' => true,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'branch_id' => $branch->id,
            ],
        );

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@ecw.com'],
            [
                'name' => 'Branch Manager',
                'phone' => '9999999992',
                'email_verified_at' => now(),
                'password' => Hash::make('Password@123'),
                'is_admin' => true,
                'role' => User::ROLE_MANAGER,
                'is_active' => true,
                'branch_id' => $branch->id,
            ],
        );

        $staff = User::query()->updateOrCreate(
            ['email' => 'staff@ecw.com'],
            [
                'name' => 'Operations Staff',
                'phone' => '9999999993',
                'email_verified_at' => now(),
                'password' => Hash::make('Password@123'),
                'is_admin' => true,
                'role' => User::ROLE_STAFF,
                'is_active' => true,
                'branch_id' => $branch->id,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'owner@ecw.com'],
            [
                'name' => 'Franchise Owner',
                'phone' => '9999999994',
                'email_verified_at' => now(),
                'password' => Hash::make('Password@123'),
                'is_admin' => true,
                'role' => User::ROLE_FRANCHISE_OWNER,
                'is_active' => true,
                'branch_id' => $secondBranch->id,
            ],
        );

        $services = Service::query()->get();
        $timeSlots = TimeSlot::query()->get();

        foreach ([
            ['name' => 'Rahul Sharma', 'phone' => '9000000001', 'email' => 'rahul@example.com', 'vehicle_type' => 'SUV', 'tag' => 'vip'],
            ['name' => 'Sneha Patel', 'phone' => '9000000002', 'email' => 'sneha@example.com', 'vehicle_type' => 'Sedan', 'tag' => 'regular'],
            ['name' => 'Arjun Mehta', 'phone' => '9000000003', 'email' => 'arjun@example.com', 'vehicle_type' => 'Hatchback', 'tag' => 'new'],
        ] as $index => $customerData) {
            $customer = Customer::query()->updateOrCreate(
                ['phone' => $customerData['phone']],
                $customerData + [
                    'branch_id' => $branch->id,
                    'vehicle_make' => 'Honda',
                    'vehicle_model' => 'City',
                    'vehicle_registration' => 'DL0'.$index.'AB1234',
                    'city' => $branch->city,
                    'state' => $branch->state,
                ],
            );

            $service = $services[$index % $services->count()];
            $slot = $timeSlots[$index % $timeSlots->count()];

            $booking = Booking::query()->updateOrCreate(
                ['booking_number' => 'DEMO-BK-00'.($index + 1)],
                [
                    'branch_id' => $branch->id,
                    'customer_id' => $customer->id,
                    'service_id' => $service->id,
                    'time_slot_id' => $slot->id,
                    'assigned_to_user_id' => $staff->id,
                    'created_by_user_id' => $admin->id,
                    'source' => 'admin',
                    'vehicle_type' => $customer->vehicle_type,
                    'vehicle_registration' => $customer->vehicle_registration,
                    'booking_date' => now()->addDays($index)->toDateString(),
                    'booking_time' => $slot->start_time,
                    'amount' => $service->price,
                    'status' => $index === 0 ? 'completed' : ($index === 1 ? 'confirmed' : 'pending'),
                    'message' => 'Demo booking seeded for CRM preview.',
                    'confirmed_at' => now(),
                    'completed_at' => $index === 0 ? now() : null,
                ],
            );

            $booking->notes()->updateOrCreate(
                ['note' => 'Vehicle inspected and ready for service.'],
                ['user_id' => $manager->id, 'is_internal' => true],
            );
        }

        foreach ([
            ['name' => 'Vikram Singh', 'phone' => '9888800001', 'email' => 'vikram@example.com', 'city' => 'Jaipur', 'state' => 'Rajasthan', 'investment_range' => '30L+', 'shop_size' => '1200 sq ft', 'status' => 'under_review', 'lead_score' => 88],
            ['name' => 'Neha Arora', 'phone' => '9888800002', 'email' => 'neha@example.com', 'city' => 'Pune', 'state' => 'Maharashtra', 'investment_range' => '20L-30L', 'shop_size' => '800 sq ft', 'status' => 'new', 'lead_score' => 74],
        ] as $leadData) {
            $application = FranchiseApplication::query()->updateOrCreate(
                ['email' => $leadData['email']],
                $leadData + [
                    'assigned_manager_id' => $manager->id,
                    'message' => 'Interested in launching a franchise in a high-density catchment.',
                    'submitted_at' => now(),
                ],
            );

            $application->notes()->updateOrCreate(
                ['note' => 'Initial lead qualification completed.'],
                ['user_id' => $manager->id],
            );
        }

        Task::query()->updateOrCreate(
            ['title' => 'Prepare premium wash bay'],
            [
                'branch_id' => $branch->id,
                'booking_id' => Booking::query()->first()?->id,
                'assigned_to_user_id' => $staff->id,
                'created_by_user_id' => $manager->id,
                'description' => 'Setup consumables and before-service inspection checklist.',
                'priority' => 'high',
                'status' => 'in_progress',
                'due_at' => now()->addHours(3),
            ],
        );
    }
}
