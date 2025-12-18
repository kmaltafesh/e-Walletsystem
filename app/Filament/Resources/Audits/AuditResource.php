<?php

namespace App\Filament\Resources\Audits;

use App\Filament\Resources\Audits\Pages\ListAudits;
use App\Filament\Resources\Audits\Pages\ViewAudit;
use OwenIt\Auditing\Models\Audit;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class AuditResource extends Resource
{
    protected static ?string $model = Audit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'التحليل وإدارة الفواتير';
    
    protected static ?string $navigationLabel = 'سجلات التدقيق التفصيلية';
    
    protected static ?string $modelLabel = 'سجل تدقيق';
    
    protected static ?string $pluralModelLabel = 'سجلات التدقيق';

    protected static ?string $recordTitleAttribute = 'id';



public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('id')->label('ID')->sortable(),

            TextColumn::make('user.name')
                ->label('User')
                ->sortable()
                ->getStateUsing(fn($record) => $record->user?->name ?? 'System'),

            TextColumn::make('auditable_type')->label('Model')->sortable(),
            TextColumn::make('auditable_id')->label('Record ID')->sortable(),

            BadgeColumn::make('event')
                ->label('Event')
                ->colors([
                    'primary' => 'created',
                    'success' => 'updated',
                    'danger' => 'deleted',
                ]),

            TextColumn::make('created_at')->label('Date')->dateTime()->sortable(),
        ])
        
        ->filters([
            SelectFilter::make('event')->options([
                'created' => 'Created',
                'updated' => 'Updated',
                'deleted' => 'Deleted',
            ]),
            SelectFilter::make('auditable_type')->label('Model Type'),
        ])
        ->actions([
            ViewAction::make(),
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
            'index' => ListAudits::route('/'),
            'view' => ViewAudit::route('/{record}'),
        ];
    }
}
