<?php

namespace App\Http\Requests\Admin;

use App\Models\ActivityReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ActivityReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report ? $this->user()->can('update', $report) : $this->user()->can('create', ActivityReport::class);
    }

    public function rules(): array
    {
        $report = $this->route('report');

        return [
            'judul' => ['required', 'string', 'max:200'],
            'unit_id' => [$this->user()->isSuperAdmin() ? 'required' : 'prohibited', 'exists:units,id'],
            'kategori' => ['required', Rule::in(array_keys(ActivityReport::categories()))],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'photos' => ['nullable', 'array', 'max:20'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['string', Rule::in($report?->photos ?? [])],
            'video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:51200'],
            'remove_video' => ['nullable', 'boolean'],
            'youtube_url' => ['nullable', 'url', 'max:500', function ($attribute, $value, $fail) {
                if (! youtube_id($value)) {
                    $fail('Masukkan tautan video YouTube yang valid.');
                }
            }],
            'action' => ['required', Rule::in(['draft', 'submit'])],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $report = $this->route('report');
            $kept = array_diff($report?->photos ?? [], $this->input('remove_photos', []));
            if (count($kept) + count($this->file('photos', [])) > 20) {
                $validator->errors()->add('photos', 'Maksimal 20 foto dalam satu laporan.');
            }
            if ($this->input('action') === 'submit' && ! $kept && ! $this->hasFile('photos')
                && ! $this->hasFile('video') && ! ($report?->video_path && ! $this->boolean('remove_video'))
                && ! $this->filled('youtube_url')) {
                $validator->errors()->add('photos', 'Tambahkan minimal satu foto, video, atau tautan YouTube sebelum dikirim.');
            }
        }];
    }
}
