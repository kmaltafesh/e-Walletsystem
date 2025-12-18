<?php

namespace App\Filament\Resources\RechargePointsResource;

use App\Filament\Resources\RechargePointsResource\Pages\ListRechargePoints;
use App\Filament\Resources\RechargePointsResource\Pages\CreateRechargePoints;
use App\Filament\Resources\RechargePointsResource\Pages\EditRechargePoints;
use App\Models\RechargePoint;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class RechargePointsResource extends Resource
{
    protected static ?string $model = RechargePoint::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';
    protected static string|UnitEnum|null $navigationGroup = 'معاملات الإدارة المالية';
    protected static ?string $navigationLabel = 'نقاط الشحن';
    protected static ?string $modelLabel = 'انشاء نقطة شحن';

    protected static ?int $navigationSort = 1;

    // السماح بالإنشاء والتعديل
    public static function canCreate(): bool
    {
        return true;
    }

    // public static function canEdit(RechargePoint $record = null): bool
    // {
    //     return true;
    // }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('بيانات نقطة الشحن')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('اسم نقطة الشحن')
                        ->required()
                        ->maxLength(255),
Select::make('agent_id')
    ->label('الوكيل')
    ->options(User::role('agent')->pluck('name', 'id'))
    ->searchable()
    ->required()
    ->reactive()
    ->afterStateUpdated(function ($state, callable $set) {
        // جلب رصيد الوكيل
        $balance = \App\Models\Wallet::where('user_id', $state)->value('balance');
        $set('balance', $balance ?? 0);

        // جلب اسم الوكيل
        $agentName = \App\Models\User::where('id', $state)->value('name');
        $set('agent_name', $agentName ?? '');
    })
    ->helperText('اختر الوكيل لهذه النقطة'),

                    TextInput::make('code')
                        ->label('رمز النقطة')
                        ->required()
                        ->maxLength(50),
                    TextInput::make('location')
                        ->label('الموقع')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('balance')
                        ->label('الرصيد الحالي')
                        ->numeric()
                        ->required()
                        ->default(0),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')
                    ->label('اسم نقطة الشحن')
                    ->searchable()
                    ->weight(FontWeight::Bold),
                TextColumn::make('code')
                    ->label('الرمز')
                    ->searchable(),
                TextColumn::make('location')
                    ->label('الموقع')
                    ->searchable(),
               TextColumn::make('balance')
    ->label('رصيد الوكيل')
    ->numeric(2)
    ->alignEnd()
    ->sortable()
    ->color(fn ($state) =>
        $state <= 0
            ? Color::Red
            : ($state < 100 ? Color::Orange : Color::Green)
            )
    ->description('رصيد محفظة الوكيل'),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => ListRechargePoints::route('/'),
            'create' => CreateRechargePoints::route('/create'),
            'edit' => EditRechargePoints::route('/{record}/edit'),
        ];
    }
}
