<?php

namespace App\Filament\Resources\PermissionResource;

use App\Filament\Resources\PermissionResource\Pages\CreatePermission;
use App\Filament\Resources\PermissionResource\Pages\EditPermission;
use App\Filament\Resources\PermissionResource\Pages\ListPermissions;
use BackedEnum;
use Filament\Actions\BulkActionGroup as ActionsBulkActionGroup;
use Filament\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Actions\DeleteBulkAction as ActionsDeleteBulkAction;
use Filament\Actions\EditAction as ActionsEditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Permission\Models\Permission;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
// استيراد الإجراءات
use UnitEnum;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    // الأيقونة والمجموعة
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;
protected static string|UnitEnum|null $navigationGroup = 'إدارة المستخدمين والصلاحيات';
    protected static ?int $navigationSort = 3; // ترتيبها بعد الأدوار
    
    protected static ?string $modelLabel = 'صلاحية';
    protected static ?string $pluralModelLabel = 'الصلاحيات';

  public static function form(Schema $schema): Schema
{
    return $schema->schema([
        ComponentsSection::make()
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('اسم الصلاحية')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                // الحقل guard_name عادة ما يكون 'web' ولا يحتاج لتعديل يدوي
                Forms\Components\TextInput::make('guard_name')
                    ->default('web')
                    ->disabled()
                    ->dehydrated(true) // يرسل القيمة حتى لو كان معطلاً
                    ->required(),
            ])
            ->columns(2),
    ]);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الصلاحية')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('guard_name')
                    ->label('Guard')
                    ->badge(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionsEditAction::make(),
                ActionsDeleteAction::make(),
            ])
            ->bulkActions([
                ActionsBulkActionGroup::make([
                    ActionsDeleteBulkAction::make(),
                ]),
            ]);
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
    public static function getPages(): array
    {
        return [
            'index' => ListPermissions::route('/'),
            'create' => CreatePermission::route('/create'),
            'edit' => EditPermission::route('/{record}/edit'),
        ];
    }
}