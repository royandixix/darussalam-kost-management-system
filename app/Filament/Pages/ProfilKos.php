<?php

namespace App\Filament\Pages;

use App\Models\KostProfile;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class ProfilKos extends Page
{
    protected static ?string $navigationLabel = 'Profil Kos';

    protected static ?string $title = 'Pengaturan Profil Kos';

    protected static ?string $slug = 'profil-kos';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon =
        'heroicon-o-building-office-2';

    protected string $view = 'filament.pages.profil-kos';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth('admin')->user()?->role === 'admin';
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $profile = KostProfile::current();

        $this->form->fill(
            $profile->only([
                'name',
                'address',
                'city',
                'province',
                'postal_code',
                'maps_url',
                'latitude',
                'longitude',
                'phone',
                'whatsapp',
                'email',
                'background_image',
            ])
        );
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->model(KostProfile::current())
            ->components([

                Section::make('Informasi Kos')
                    ->description(
                        'Identitas dan alamat resmi Darussalam Kost.'
                    )
                    ->icon('heroicon-o-home-modern')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Kos')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        TextInput::make('city')
                            ->label('Kota / Kabupaten')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('province')
                            ->label('Provinsi')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('postal_code')
                            ->label('Kode Pos')
                            ->regex('/^[0-9]{5}$/')
                            ->maxLength(5),

                    ])
                    ->columns(2),

                Section::make('Lokasi Google Maps')
                    ->description(
                        'Tentukan lokasi kos untuk memudahkan penghuni menemukan alamat.'
                    )
                    ->icon('heroicon-o-map-pin')
                    ->schema([

                        TextInput::make('maps_url')
                            ->label('Link Google Maps')
                            ->url()
                            ->maxLength(2000)
                            ->placeholder('https://maps.app.goo.gl/...')
                            ->helperText(
                                'Kosongkan untuk menggunakan pencarian alamat otomatis.'
                            )
                            ->columnSpanFull(),

                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->step('any')
                            ->helperText('Koordinat lintang lokasi kos.'),

                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->step('any')
                            ->helperText('Koordinat bujur lokasi kos.'),

                    ])
                    ->columns(2),

                Section::make('Kontak Pengelola')
                    ->description(
                        'Informasi kontak yang dapat dihubungi oleh penghuni.'
                    )
                    ->icon('heroicon-o-phone')
                    ->schema([

                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(30),

                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->regex('/^(?:08|628|\+628)[0-9]{7,12}$/')
                            ->maxLength(30)
                            ->helperText(
                                'Gunakan nomor aktif dengan awalan 08 atau 62 tanpa spasi.'
                            ),

                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->maxLength(255)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Section::make('Foto Background Kos')
                    ->description(
                        'Unggah foto asli bangunan Darussalam Kost.'
                    )
                    ->icon('heroicon-o-photo')
                    ->schema([

                        FileUpload::make('background_image')
                            ->label('Foto Background')
                            ->disk('public')
                            ->directory('kost-backgrounds')
                            ->visibility('public')
                            ->image()
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(5120)
                            ->imagePreviewHeight('250')
                            ->helperText(
                                'JPG, PNG atau WEBP. Maksimal 5 MB. Disarankan foto horizontal 1920 × 1080 piksel.'
                            )
                            ->columnSpanFull(),

                    ]),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->form->getState();

        if (
            filled($data['latitude'] ?? null)
            !== filled($data['longitude'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'data.latitude' =>
                    'Latitude dan longitude harus diisi bersamaan.',
            ]);
        }

        if (filled($data['maps_url'] ?? null)) {

            $url = parse_url($data['maps_url']);

            $allowed = [
                'google.com',
                'www.google.com',
                'maps.google.com',
                'maps.app.goo.gl',
            ];

            if (
                ($url['scheme'] ?? '') !== 'https'
                || !in_array(
                    strtolower($url['host'] ?? ''),
                    $allowed,
                    true
                )
                || isset($url['user'])
                || isset($url['pass'])
            ) {
                throw ValidationException::withMessages([
                    'data.maps_url' =>
                        'Gunakan link HTTPS Google Maps yang valid.',
                ]);
            }
        }

        foreach ([
            'latitude',
            'longitude',
            'maps_url',
            'phone',
            'whatsapp',
            'email',
            'postal_code',
        ] as $key) {
            if (blank($data[$key] ?? null)) {
                $data[$key] = null;
            }
        }

        $profile = KostProfile::current();

        $profile->fill($data);
        $profile->saveOrFail();

        $this->form->fill(
            $profile->fresh()->only(array_keys($data))
        );

        Notification::make()
            ->title('Profil Kos Berhasil Diperbarui')
            ->body('Perubahan informasi kos telah disimpan.')
            ->success()
            ->send();
    }
}
