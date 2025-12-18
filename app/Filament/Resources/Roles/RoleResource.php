<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Pages\ViewRole;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use App\Filament\Resources\Roles\Tables\RolesTable;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class RoleResource extends Resource
{
    // النموذج المرتبط
    protected static ?string $model = Role::class;

    // أيقونة التنقل في القائمة
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

  
  // المجموعة التي يظهر فيها في القائمة
protected static string|UnitEnum|null $navigationGroup = 'إدارة المستخدمين والصلاحيات';

    // اسم السجل للعرض
    protected static ?string $recordTitleAttribute = 'name';

    // ======== FORM ========
   public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            
            TextInput::make('name')
                ->label('اسم الدور')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Select::make('permissions')
                ->label('الصلاحيات')
                ->multiple()
                ->relationship('permissions', 'name')
                ->preload()
                ->searchable()
                ->columnSpanFull(),

            Hidden::make('guard_name')
                ->default('web'),
        ]);
    }

    // ======== TABLE ========
    public static function table(Table $table): Table
    {
        return RolesTable::configure($table);
    }
public static function shouldRegisterNavigation(): bool
{
    /** @var User|null $user */
    $user = Auth::user();

    return $user?->hasRole('admin') ?? false;
}
public static function canAccess(): bool
{
    /** @var User|null $user */
    $user = Auth::user();

    return $user?->hasRole('admin') ?? false;
}
// داخل كلاس RoleResource

// public static function canViewAny(): bool
// {
//     // فحص الصلاحية يدوياً هنا
// /** @var User|null $user */
//     $user = Auth::user();

//     return $user?->hasRole('admin') ?? false;}
    // ======== PAGES ========
    public static function getPages(): array
    {
        return [
            'index'  => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'view'   => ViewRole::route('/{record}'),
            'edit'   => EditRole::route('/{record}/edit'),
        ];
    }
}
