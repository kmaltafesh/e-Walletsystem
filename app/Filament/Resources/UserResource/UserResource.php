<?php

namespace App\Filament\Resources\UserResource;

use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\Schemas\UserForm;
use App\Filament\Resources\UserResource\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

// ... الكلاسات الأخرى


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users'; // تغيير الأيقونة لتناسب المستخدمين
protected static string|UnitEnum|null $navigationGroup = 'إدارة المستخدمين والصلاحيات';
    protected static ?int $navigationSort = 1;
    
    protected static ?string $modelLabel = 'مستخدم';
    protected static ?string $pluralModelLabel = 'المستخدمون';
    protected static ?string $recordTitleAttribute = 'name';

    // **التصحيح: الدالة تستقبل وتُعيد Form**

public static function form(Schema $schema): Schema
{
    return UserForm::configure($schema);
}
    public static function table(Table $table): Table
    {
        // نفترض أن UsersTable::configure() موجودة في مسارها الصحيح
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // تذكر إضافة BillsRelationManager هنا لربط فواتير المستخدم
        ];
    }
// public static function canAccess(): bool
// {
//     /** @var User|null $user */
//     $user = Auth::user();

//     return $user?->hasRole('admin') ?? false;
// }
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            // 'view' => Pages\ViewUser::route('/{record}'), // تم حذفه لتجنب التعارض إذا لم يكن موجودًا
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}