<?php

namespace App\Filament\Resources\RechargeTransactionResource;

use App\Filament\Resources\RechargeTransactionResource\Pages;
use App\Filament\Resources\RechargeTransactionResource\Pages\CreateRechargeTransaction;
use App\Filament\Resources\RechargeTransactionResource\Pages\EditRechargeTransaction;
use App\Filament\Resources\RechargeTransactionResource\Pages\ListRechargeTransactions;
use App\Models\RechargeTransaction;
use App\Models\Topup;
use App\Models\User;
use Filament\Tables\Table;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class RechargeTransactionResource extends Resource
{
    protected static ?string $model = RechargeTransaction::class;

    protected static ?string $navigationLabel = 'معاملات الشحن';
    protected static ?string $pluralModelLabel = 'معاملات الشحن';
    protected static ?string $modelLabel = 'معاملة شحن';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;
    protected static string|UnitEnum|null $navigationGroup  = 'معاملات الإدارة المالية';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('topup_id')
                ->label('عملية الشحن')
                ->options(
                    Topup::with('wallet.user')->get()->mapWithKeys(function ($topup) {
                        return [
                            $topup->id => $topup->wallet->user->name
                                . ' - ' . $topup->wallet->uuid
                                . ' - ' . number_format($topup->amount, 2)
                                . ' ILS'
                                . ' - ' . ucfirst($topup->status)
                        ];
                    })
                )
                ->searchable()
                ->required(),

            Select::make('agent_id')
                ->label('الوكيل')
                ->options(User::role('agent')->pluck('name', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('approved_amount')
                ->label('المبلغ المعتمد')
                ->numeric()
                ->required(),

            Select::make('status')
                ->label('الحالة')
                ->options([
                    'approved' => 'مقبول',
                    'rejected' => 'مرفوض',
                ])
                ->default('approved')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),

                TextColumn::make('topup_id')
                    ->label('عملية الشحن')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('agent.name')
                    ->label('الوكيل')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('approved_amount')
                    ->label('المبلغ')
                    ->money('ILS')
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'success' => 'approved',
                        'danger'  => 'rejected',
                    ]),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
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
            'index'  => ListRechargeTransactions::route('/'),
            'create' => CreateRechargeTransaction::route('/create'),
            'edit'   => EditRechargeTransaction::route('/{record}/edit'),
        ];
    }
}
