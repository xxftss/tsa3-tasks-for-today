<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class UserSeeder extends Seeder
{
 public function run(): void {
  if (User::count() > 1) { throw new \RuntimeException('TSA3 expects exactly one user. No existing users were deleted; inspect the database before seeding again.'); }
  $data = ['username' => config('profile.username'), 'full_name' => config('profile.full_name'), 'email' => config('profile.email')];
  if (! is_string($data['username']) || trim($data['username']) === '' || strlen($data['username']) > 100
   || ! is_string($data['full_name']) || trim($data['full_name']) === '' || strlen($data['full_name']) > 255
   || ! is_string($data['email']) || strlen($data['email']) > 255 || ! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
   throw new \InvalidArgumentException('Set a nonempty PROFILE_USERNAME, PROFILE_FULL_NAME and valid PROFILE_EMAIL in .env.');
  }
  $user = User::first() ?? new User;
  $user->fill($data)->save();
 }
}
