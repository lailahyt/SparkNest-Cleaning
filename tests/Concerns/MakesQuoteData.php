<?php

namespace Tests\Concerns;

use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Arr;

/** Pembuat data kecil untuk tes (proyek ini belum punya factory Service / QuoteRequest). */
trait MakesQuoteData
{
    private int $dataCounter = 0;

    protected function makeService(array $attributes = []): Service
    {
        $this->dataCounter++;

        return Service::create($attributes + [
            'name'        => 'Test Service ' . $this->dataCounter,
            'description' => 'A short description.',
            'is_active'   => true,
        ]);
    }

    protected function makeRequest(Service $service, array $attributes = []): QuoteRequest
    {
        $this->dataCounter++;

        $request = new QuoteRequest(Arr::except($attributes, ['created_at']) + [
            'name'       => 'Person ' . $this->dataCounter,
            'email'      => 'person' . $this->dataCounter . '@example.test',
            'service_id' => $service->id,
            'home_size'  => '1-2',
            'status'     => QuoteRequest::STATUS_NEW,
        ]);

        // created_at tidak ada di $fillable, jadi diisi langsung.
        if (isset($attributes['created_at'])) {
            $request->created_at = $attributes['created_at'];
        }

        $request->save();

        return $request;
    }

    protected function makeAdmin(string $password = 'correct-horse-battery'): User
    {
        return User::factory()->create([
            'email'    => 'admin@sparknest.test',
            'password' => $password, // di-hash otomatis oleh cast 'hashed'
        ]);
    }
}
