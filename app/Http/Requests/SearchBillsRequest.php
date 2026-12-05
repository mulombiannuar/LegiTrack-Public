<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchBillsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => 'nullable|string|max:200',
            'search' => 'nullable|string|max:200',                 // older links and the home page search
            'house' => 'nullable|integer|min:1',
            'house_category_id' => 'nullable|integer|min:1',       // older links
            'status' => 'nullable|string|in:before_parliament,passed,became_law,did_not_proceed',
            'category' => 'nullable|string|in:ordinary,money,county,constitutional',
            'open' => 'nullable|boolean',
            'year' => 'nullable|integer|min:1963|max:'.(now()->year + 1),
            'sponsor' => 'nullable|integer|min:1',
            'committee' => 'nullable|integer|min:1',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
            'following' => 'nullable|boolean',
            'sort' => 'nullable|string|in:recent,oldest,title',
            'page' => 'nullable|integer|min:1|max:10000',
        ];
    }

    /**
     * The filters in use, without empty ones, as LegiTrack's public API takes them.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        return array_filter([
            'q' => $this->input('q', $this->input('search')),
            'house' => $this->input('house', $this->input('house_category_id')),
            'status' => $this->input('status'),
            'category' => $this->input('category'),
            'year' => $this->input('year'),
            'sponsor' => $this->input('sponsor'),
            'committee' => $this->input('committee'),
            'from' => $this->input('from'),
            'to' => $this->input('to'),
            // Only for signed-in visitors: it needs to know who they are.
            'following' => $this->boolean('following') && auth()->check() ? 1 : null,
            'open' => $this->boolean('open') ? 1 : null,
            'sort' => $this->input('sort'),
        ], fn ($value) => $value !== null && $value !== '');
    }
}
