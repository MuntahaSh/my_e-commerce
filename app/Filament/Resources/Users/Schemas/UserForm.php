<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Resources\Users\Pages\CreateUser;
use Carbon\Carbon;
use Carbon\Traits\Timestamp;
use DateTime;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Type\Time;

use function Illuminate\Support\now as SupportNow;
use function Symfony\Component\Clock\now;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->label('Email Adress')->email()->maxLength(255)->unique(ignoreRecord: true)->required(),
                DateTimePicker::make('email_verified_at')->label('Email Verified At')->default(now()->format('Y-m-d H:i:s')),
            // DateTimePicker::make('email_verified_at')->label('Email Verified At')->default(Carbon::now()),  //another way to set default current date time

                TextInput::make('password')->password()
                ->dehydrated(fn($state) => filled($state)) //✅ Meaning: only save the password if the user actually typed something.{useful for edit forms, so leaving the password blank doesn’t overwrite the existing password.
                ->required(fn( Page $livewire): bool => $livewire instanceof CreateRecord), // this mean make password when creat user page not edit user page {password is required when creating a user, but optional when editing a user.}




            ]);
    }
}
