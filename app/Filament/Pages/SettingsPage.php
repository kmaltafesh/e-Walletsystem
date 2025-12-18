<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

class SettingsPage extends Page implements Forms\Contracts\HasForms
{
        use Forms\Concerns\InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog'; // أيقونة الترس
    protected  string $view = 'filament.pages.settings-page';
    protected static ?string $navigationLabel = 'الإعدادات';
    protected static string|UnitEnum|null $navigationGroup = 'إعدادات الحساب'; // اختيارياً لتجميعها
       public $name;
    public $email;
    public $password;
    public $password_confirmation;

      public function mount(): void
    {
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('name')->required()->unique()->maxLength(255),
            TextInput::make('email')->required()->email()->unique()->maxLength(255),
           TextInput::make('password')->password()->confirmed()->minLength(8),
           TextInput::make('password_confirmation')->password()->label('تأكيد كلمة المرور'),
        ];
    }

  public function submit()
    {
        $data = $this->form->getState();

        $user = Auth::user();
        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
/** @var User $user */
        $user->save();

 Notification::make()
        ->success()
        ->title('تم تحديث البيانات')
        ->body('تم تحديث بيانات الحساب بنجاح.')
        ->send();    }

}

