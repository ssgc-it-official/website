<?php

namespace App\Livewire;

use App\Models\Feedback;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class FeedbackForm extends Component
{
    use WithFileUploads;

    public string $page = '';

    public array $selectedCategories = [];

    public string $otherCategory = '';

    public $screenshot = null;

    public string $suggestionDetails = '';

    public bool $submitted = false;

    public array $submissionSummary = [];

    /**
     * Hard-coded pages list from pages.xlsx (deduplicated while preserving exact strings)
     */
    #[Computed]
    public function pages(): array
    {
        return array_values(array_unique([
            'Active Tenders',
            'Advertisement',
            'Annual Procurement Plan 2026-27',
            'Annual Progress On Business Plan FY 2024-2027',
            'Apply For Commercial Gas Connection',
            'Apply For Industrial Gas Connection',
            'Bill Advertisement',
            'Bill Payment Options',
            'Blacklisted Firms',
            'Blaclisting Mechanism',
            'BOD',
            'Business Princeiples & Ethics Policy',
            'Capacity Information - Distribution Balochistan',
            'Capacity Information - Distribution Karachi',
            'Capacity Information - Distribution Sindh',
            'Capacity Information - GAS Transmission',
            'Chairman, Md, and DMD',
            'Check Gas Line For Leakages',
            'Commercial Connection Contract',
            'Commercial Connection Form',
            'Commercial Rates',
            'Company Offices',
            'Complaint Types and Estimagted Resulution Timelines',
            'Complaints / Feedback',
            'Consent For Electronic Transmissioon Of Annual Audited Financial Statements',
            'Consumer Service Manual',
            'Contact For Investment Assistance / Grievances',
            'Conversion Of Physical Shares Of SSGCL Into Book Entryh Form',
            'Core Values',
            'Corporate Briefing Presentation',
            'Corporate Briefing Session (CBS)',
            'Credit Rating',
            'Customer Facilitation Centers',
            'Dividend Mandate Form',
            'Domestic Bill Calculator',
            'Domestic Connection Form',
            'Domestic Rates',
            'Draft Minutes Of The 71st Annual General Meeting',
            'Environmental Impact Assessment RLNG-II',
            'Events',
            'Federal Ombudsman Numbers',
            'Financial Reports',
            'Flame Magazine',
            'Form Of Proxy (71st AGM)',
            'Frequently Asked Questions',
            'Gender Pay Gap',
            'Gireveance Redressal Committee',
            'GMs',
            'How Customers can Complain',
            'HSE Integrated Management Systme Handbook',
            'HSEQA Policy',
            'Importan Circulars / Notifications',
            'Important Numbers',
            'Industrial Connection Contract',
            'Industrial Connection Form',
            'Industrial Rates',
            'Investors Relation',
            'License for Transmission, Distribution, and Sale of Natural GAS',
            'List of Focal Persons',
            'LPG Air Mix',
            'Meter Manufacturing Plant',
            'Mission',
            'Most - Procured Material',
            'New Domestic & Commercial Gas Connection Application Processing',
            'News',
            'Notice Of The 71st Annual General Meeting',
            'Notice Of The Corporate Briefing Session',
            'Operation Grift Updates',
            'Pakistan Gas Network Code',
            'Pakistan Gas Network Code - Amendment',
            'Press Releases',
            'Process Of GAS Connection (Domestic/Commercial/Industrial)',
            'Profile',
            'Public Conplaints Resolution Mechanism',
            'RLNG Contract - Industrial',
            'RLNG Provisional Price',
            'Safety Education',
            'Scrutinizer Report',
            'Scrutinizer Report For AGM 2022 Held On 29 December 2023',
            'SECP Conpliance Certificate',
            'SGM',
            'Social Media',
            'SSGC Whistle Blowing Mechanism',
            'Statement Of Corporate Intent',
            'State-Owned Enterprises',
            'Ten Years At A Glance',
            'Tender Evaluations',
            'Three - Quotation Tenders',
            'Unclaimed Dividend & Shares',
            'Update Your Cnic',
            'View Bill',
            'Vision',
        ]));
    }

    /**
     * Hard-coded suggestion categories
     */
    #[Computed]
    public function categories(): array
    {
        return [
            'Spelling / Grammar Mistake',
            'Color Scheme / Theme Improvement',
            'UI / Layout Design Enhancement',
            'Page Speed & Performance',
            'New Feature Request',
            'Navigation & Usability',
            'Data / Content Update',
            'Other Suggestion',
        ];
    }

    protected function rules(): array
    {
        $hasOther = in_array('Other Suggestion', $this->selectedCategories, true);

        return [
            'page' => ['required', 'string', Rule::in($this->pages)],
            'selectedCategories' => ['required', 'array', 'min:1'],
            'selectedCategories.*' => ['required', 'string', Rule::in($this->categories)],
            'otherCategory' => [
                Rule::requiredIf($hasOther),
                'nullable',
                'string',
                'min:3',
                'max:150',
            ],
            'screenshot' => [
                'nullable',
                'file',
                'mimes:png,webp,jpg,jpeg',
                'max:2048', // 2 MB limit (2048 KB)
            ],
            'suggestionDetails' => ['required', 'string', 'min:10', 'max:600'],
        ];
    }

    protected function messages(): array
    {
        return [
            'page.required' => 'Please select the page you are providing feedback on.',
            'page.in' => 'Please select a valid page from the list.',
            'selectedCategories.required' => 'Please select at least one Suggestion Category.',
            'selectedCategories.min' => 'Please select at least one Suggestion Category.',
            'otherCategory.required' => 'Please specify your custom suggestion category.',
            'otherCategory.min' => 'Please enter at least 3 characters.',
            'screenshot.mimes' => 'Only PNG, WEBP, JPG, and JPEG images are allowed.',
            'screenshot.max' => 'Screenshot size must not exceed 2 MB.',
            'suggestionDetails.required' => 'Please enter your suggestion details or comments.',
            'suggestionDetails.min' => 'Please provide at least 10 characters so we can review your input.',
            'suggestionDetails.max' => 'Suggestion details cannot exceed 600 characters.',
        ];
    }

    public function updatedScreenshot(): void
    {
        $this->validateOnly('screenshot');
    }

    public function updatedSelectedCategories(): void
    {
        if (! in_array('Other Suggestion', $this->selectedCategories, true)) {
            $this->otherCategory = '';
            $this->resetValidation('otherCategory');
        }

        if (count($this->selectedCategories) > 0) {
            $this->resetValidation('selectedCategories');
        }
    }

    public function removeCategory(string $category): void
    {
        $this->selectedCategories = array_values(
            array_filter($this->selectedCategories, fn (string $item) => $item !== $category)
        );

        $this->updatedSelectedCategories();
    }

    public function removeScreenshot(): void
    {
        $this->screenshot = null;
        $this->resetValidation('screenshot');
    }

    public function clearForm(): void
    {
        $this->reset([
            'page',
            'selectedCategories',
            'otherCategory',
            'screenshot',
            'suggestionDetails',
        ]);
        $this->resetValidation();
    }

    public function submitAnother(): void
    {
        $this->clearForm();
        $this->submitted = false;
        $this->submissionSummary = [];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $screenshotPath = null;
        $screenshotOriginalName = null;

        if ($this->screenshot) {
            $screenshotOriginalName = $this->screenshot->getClientOriginalName();
            $screenshotPath = $this->screenshot->store('feedback-screenshots', 'public');
        }

        $ticketReference = '#SSGC-'.strtoupper(Str::random(6));
        while (Feedback::where('ticket_reference', $ticketReference)->exists()) {
            $ticketReference = '#SSGC-'.strtoupper(Str::random(6));
        }

        $feedback = DB::transaction(function () use ($validated, $ticketReference, $screenshotPath, $screenshotOriginalName) {
            $feedback = Feedback::create([
                'ticket_reference' => $ticketReference,
                'page' => $validated['page'],
                'suggestion_details' => trim($validated['suggestionDetails']),
                'screenshot_path' => $screenshotPath,
                'screenshot_original_name' => $screenshotOriginalName,
            ]);

            foreach ($validated['selectedCategories'] as $category) {
                $feedback->details()->create([
                    'category' => $category,
                    'other_category' => $category === 'Other Suggestion'
                        ? trim($validated['otherCategory'])
                        : null,
                ]);
            }

            return $feedback;
        });

        $formattedCategories = collect($validated['selectedCategories'])->map(function (string $cat) use ($validated) {
            return $cat === 'Other Suggestion'
                ? 'Other: '.trim($validated['otherCategory'])
                : $cat;
        })->implode(' • ');

        $this->submissionSummary = [
            'ticket_reference' => $feedback->ticket_reference,
            'page' => $feedback->page,
            'categories' => $formattedCategories,
            'details' => $feedback->suggestion_details,
            'screenshot_url' => $screenshotPath ? asset('storage/'.$screenshotPath) : null,
            'screenshot_name' => $screenshotOriginalName,
        ];

        $this->submitted = true;
    }

    public function render()
    {
        $navItems = MenuItem::activeTree();

        return view('livewire.feedback-form')->layout('layouts.feedback', ['navItems' => $navItems]);
    }
}
