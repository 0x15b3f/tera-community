<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Settings extends Component
{
    use RequiresAdmin;

    public array $values = [];

    public string $adminName = '';

    public string $adminEmail = '';

    public string $newPassword = '';

    public function mount(): void
    {
        foreach (Setting::DEFAULTS as $key => $default) {
            $this->values[$key] = (string) Setting::get($key, $default);
        }

        $admin = auth()->user();
        $this->adminName = $admin?->name ?? '';
        $this->adminEmail = $admin?->email ?? '';
    }

    public function save(): void
    {
        $data = $this->validate([
            'values.site.name' => ['required', 'string', 'max:60'],
            'values.site.tagline' => ['required', 'string', 'max:80'],
            'values.site.hero_title' => ['required', 'string', 'max:120'],
            'values.site.hero_sub' => ['required', 'string', 'max:200'],
            'values.site.phone' => ['nullable', 'string', 'max:20'],
            'values.site.whatsapp' => ['nullable', 'string', 'max:20'],
            'values.site.village_lat' => ['required', 'numeric', 'between:-90,90'],
            'values.site.village_lng' => ['required', 'numeric', 'between:-180,180'],
            'values.about.intro' => ['nullable', 'string', 'max:600'],
            'values.martyrs.intro' => ['nullable', 'string', 'max:600'],
            'values.admin.greeting_name' => ['required', 'string', 'max:40'],
        ], [
            'values.site.name.required' => 'اسم الموقع مطلوب.',
            'values.site.village_lat.required' => 'إحداثيات القرية مطلوبة.',
        ]);

        foreach ($data['values'] as $key => $value) {
            Setting::put($key, (string) $value);
        }

        session()->flash('status', 'تم حفظ الإعدادات.');
    }

    public function saveAccount(): void
    {
        $data = $this->validate([
            'adminName' => ['required', 'string', 'max:80'],
            'adminEmail' => ['required', 'email', 'max:120'],
            'newPassword' => ['nullable', 'string', 'min:8'],
        ], [
            'adminName.required' => 'الاسم مطلوب.',
            'adminEmail.required' => 'الإيميل مطلوب.',
            'newPassword.min' => 'الباسورد لازم يكون ٨ حروف على الأقل.',
        ]);

        $user = User::find(auth()->id());
        $user->name = $data['adminName'];
        $user->email = $data['adminEmail'];

        if (filled($data['newPassword'])) {
            $user->password = Hash::make($data['newPassword']);
        }

        $user->save();
        $this->newPassword = '';
        session()->flash('status', 'تم تحديث بيانات الحساب.');
    }

    public function render()
    {
        return view('livewire.admin.settings')->layout('components.layouts.admin', ['title' => 'الإعدادات']);
    }
}
