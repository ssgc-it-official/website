<div
    class="bg-slate-100 text-slate-800 antialiased min-h-screen py-8 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <!-- Main Container Card -->
    <main
        class="w-full max-w-3xl bg-white rounded-2xl shadow-xl shadow-slate-300/60 border border-slate-200/80 overflow-hidden transition-all duration-300 py-5">

        <!-- Corporate Top Accent Bar -->
        <div
            class="h-2.5 bg-gradient-to-r from-[#F37B1D] via-[#FF8C2E] via-70% via-[#FFE600] via-85% to-[#0054A6]"></div>

        <!-- Corporate Form Header -->
        <div class="border-b border-orange-100/80 bg-gradient-to-r from-[#FFF7F0] via-[#FFFBF5] to-[#F4F8FD]">
            <div class="px-6 py-5 sm:px-10 flex items-center gap-4 sm:gap-5">
                <!-- Official SSGC Flame Logo SVG -->
                <div class="shrink-0 flex items-center">
                    <svg class="h-14 sm:h-16 w-auto" viewBox="0 0 64 90" fill="none" xmlns="http://www.w3.org/2000/svg"
                         role="img" aria-label="Sui Southern Gas Company Official Logo">
                        <path
                            d="M35.5 3.5C34.2 11.2 26.5 18.8 20.6 28.5C15.5 36.8 14.8 47.6 19.6 55.2C22.8 60.2 27.4 62 32 62C36.8 62 41.4 60 44.5 54.8C49.2 46.8 48.2 35.8 43.2 26.2C39.2 18.5 35.2 11.2 35.5 3.5Z"
                            fill="#F37B1D"/>
                        <path
                            d="M31.6 20.2C28.2 25.8 23.2 32.5 21.4 40.4C19.8 47.6 21.6 54.8 25.8 59.2C27.8 61.2 29.8 62 32 62C34.2 62 36.3 61.1 38.2 59.1C42.3 54.6 44 47.4 42.3 40.2C40.4 32.4 35.2 25.6 31.6 20.2Z"
                            fill="#FFE600"/>
                        <path
                            d="M31.8 31.8C29.4 36.2 25.8 41.5 24.8 47.5C23.8 53.2 25.6 58.6 29.2 61.1C30.2 61.8 31.1 62 32 62C32.9 62 33.8 61.8 34.8 61.1C38.4 58.6 40.2 53.2 39.2 47.5C38.2 41.5 34.4 36.2 31.8 31.8Z"
                            fill="#0054A6"/>
                        <text x="32" y="81.5" text-anchor="middle" fill="#111827"
                              font-family="'Arial Narrow', 'Roboto Condensed', Inter, sans-serif" font-weight="900"
                              font-size="18.5" textLength="44" lengthAdjust="spacingAndGlyphs">SSGC
                        </text>
                    </svg>
                </div>

                <!-- Vertical Corporate Divider -->
                <div class="h-14 sm:h-16 w-[1.5px] bg-slate-900 shrink-0"></div>

                <!-- Company Official Name -->
                <div>
                    <h1 class="text-[#111827] text-lg sm:text-2xl font-extrabold tracking-tight leading-tight">
                        Sui Southern Gas<br class="sm:hidden"> Company Limited
                    </h1>
                </div>
            </div>

            <!-- Form Title & Description Sub-Header -->
            <div class="px-5 pb-6 sm:px-8 sm:pb-7">
                <div
                    class="px-6 py-4 sm:px-8 sm:py-5 rounded-3xl bg-gradient-to-r from-[#FFF3E6] via-[#FFF8EB] via-75% to-[#EDF5FF] shadow-sm shadow-orange-900/5 border border-[#F9CFA8] border-b-[3px] border-b-[#F37B1D]">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#F37B1D] shrink-0"></span>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#004B87] tracking-wide">
                            New Website Feedback and Suggestion Form
                        </h2>
                    </div>
                    <p class="mt-1.5 text-xs sm:text-sm text-[#4A4E5A] leading-relaxed">
                        Share your valuable inputs, system improvement ideas, UI/color feedback, or spelling corrections
                        along with an optional reference screenshot.
                    </p>
                </div>
            </div>
        </div>

        @if (! $submitted)
            <!-- Interactive Form Section -->
            <div class="p-6 sm:p-10">
                <form wire:submit="submit" novalidate class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Paired Suggestion Topic + Visual Reference Box -->
                        <div class="md:col-span-2 bg-slate-50/90 p-5 rounded-2xl border border-slate-200/90 space-y-5">
                            <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#F37B1D]"></span>
                                <h3 class="text-sm font-bold text-[#004B87] uppercase tracking-wide">
                                    Suggestion Topic &amp; Visual Reference
                                </h3>
                            </div>

                            <!-- 1. Page Dropdown -->
                            <div class="grid grid-cols-1 gap-2 items-start">
                                <label for="page" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    1. Page <span class="text-[#F37B1D]">*</span>
                                </label>

                                <div class="relative w-full">
                                    <select id="page" wire:model.live="page" required
                                        @class([
                                            'appearance-none w-full px-4 py-2.5 pr-10 rounded-xl border bg-white text-slate-900 text-sm transition duration-150 focus:outline-none focus:ring-2',
                                            'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('page'),
                                            'border-slate-300 hover:border-[#F37B1D]/70 focus:ring-[#F37B1D]/20 focus:border-[#F37B1D]' => ! $errors->has('page'),
                                        ])>
                                        <option value="">Select Page...</option>
                                        @foreach ($this->pages as $pageOption)
                                            <option value="{{ $pageOption }}">{{ $pageOption }}</option>
                                        @endforeach
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                @error('page')
                                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                                <!-- 2. Suggestion Category Multi-Select Dropdown -->
                                <div>
                                    <label id="suggestionCategoryLabel" for="suggestionDropdownBtn"
                                           class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        2. Suggestion Category <span class="text-[#F37B1D]">*</span>
                                        <span class="text-xs font-normal text-slate-400">(Select one or more)</span>
                                    </label>

                                    <div x-data="{ open: false }"
                                         @click.outside="open = false"
                                         @keydown.escape.window="open = false"
                                         class="relative">

                                        <!-- Dropdown Trigger / Pill Box -->
                                        <div id="suggestionDropdownBtn"
                                             tabindex="0"
                                             role="combobox"
                                             :aria-expanded="open"
                                             aria-haspopup="listbox"
                                             aria-labelledby="suggestionCategoryLabel"
                                             @click="open = !open"
                                             @keydown.enter.prevent="open = !open"
                                             @keydown.space.prevent="open = !open"
                                             :class="open ? 'border-[#F37B1D] ring-2 ring-[#F37B1D]/20' : '{{ $errors->has('selectedCategories') ? 'border-rose-500' : 'border-slate-300' }}'"
                                             class="w-full min-h-[44px] px-3 py-2 pr-9 rounded-xl border bg-white text-slate-900 text-sm transition duration-150 cursor-pointer flex flex-wrap items-center gap-1.5 hover:border-[#F37B1D]/70 focus:outline-none">

                                            @if (empty($selectedCategories))
                                                <span class="text-slate-400 py-0.5 px-1 select-none">Select Suggestion Categories...</span>
                                            @else
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    @foreach ($selectedCategories as $selectedCat)
                                                        @php $isOther = $selectedCat === 'Other Suggestion'; @endphp
                                                        <span wire:key="pill-{{ md5($selectedCat) }}"
                                                              @class([
                                                                  'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-xs font-semibold border',
                                                                  'bg-[#FEF1E8] text-[#D95B10] border-[#F37021]/30' => $isOther,
                                                                  'bg-[#E6F0F8] text-[#004B87] border-[#004B87]/20' => ! $isOther,
                                                              ])>
                                                            <span>{{ $selectedCat }}</span>
                                                            <button type="button"
                                                                    wire:click.stop="removeCategory({{ \Illuminate\Support\Js::from($selectedCat) }})"
                                                                    aria-label="Remove {{ $selectedCat }}"
                                                                    class="ml-0.5 rounded-full p-0.5 hover:bg-black/10 transition focus:outline-none">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                     viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                          stroke-width="2.5"
                                                                          d="M6 18L18 6M6 6l12 12"></path>
                                                                </svg>
                                                            </button>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif

                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                                <svg :class="open ? 'rotate-180 text-[#F37B1D]' : ''"
                                                     class="h-4 w-4 transition-transform duration-200" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </div>
                                        </div>

                                        <!-- Dropdown Checklist Menu -->
                                        <div x-show="open"
                                             x-transition.opacity.duration.150ms
                                             style="display: none;"
                                             role="listbox"
                                             aria-multiselectable="true"
                                             class="absolute z-30 mt-1.5 w-full max-h-60 overflow-y-auto rounded-xl border border-[#F37B1D]/45 bg-white shadow-lg shadow-slate-300/50 py-1.5 divide-y divide-slate-100">
                                            @foreach ($this->categories as $categoryOption)
                                                @php $isOtherOpt = $categoryOption === 'Other Suggestion'; @endphp
                                                <label wire:key="cat-{{ md5($categoryOption) }}"
                                                    @class([
                                                        'flex items-center gap-2.5 px-3.5 py-2.5 text-sm cursor-pointer transition',
                                                        'font-medium text-[#004B87] hover:bg-orange-50/80' => $isOtherOpt,
                                                        'text-slate-700 hover:bg-orange-50/60' => ! $isOtherOpt,
                                                    ])>
                                                    <input type="checkbox"
                                                           wire:model.live="selectedCategories"
                                                           value="{{ $categoryOption }}"
                                                           class="h-4 w-4 rounded border-slate-300 accent-[#F37B1D] text-[#F37B1D] focus:ring-[#F37B1D]">
                                                    <span>{{ $categoryOption }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    @error('selectedCategories')
                                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                    @error('selectedCategories.*')
                                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror

                                    <!-- Conditional "Other Suggestion" Text Box -->
                                    @if (in_array('Other Suggestion', $selectedCategories, true))
                                        <div
                                            class="mt-3 p-3 rounded-xl bg-white border border-[#F37B1D]/45 shadow-sm transition-all duration-200">
                                            <label for="otherCategory"
                                                   class="block text-xs font-semibold text-[#004B87] mb-1">
                                                Specify Other Suggestion Category <span class="text-[#F37B1D]">*</span>
                                            </label>
                                            <input type="text"
                                                   id="otherCategory"
                                                   wire:model.blur="otherCategory"
                                                   placeholder="Enter your custom suggestion topic..."
                                                @class([
                                                    'w-full px-3.5 py-2 rounded-lg border bg-white text-slate-900 placeholder-slate-400 text-sm transition duration-150 focus:outline-none focus:ring-2',
                                                    'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('otherCategory'),
                                                    'border-slate-300 hover:border-[#F37B1D]/70 focus:ring-[#F37B1D]/20 focus:border-[#F37B1D]' => ! $errors->has('otherCategory'),
                                                ])>
                                            @error('otherCategory')
                                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endif

                                    <p class="mt-2 text-xs text-slate-500">
                                        Click to select multiple categories. Choosing <strong>Other Suggestion</strong>
                                        opens a custom text field.
                                    </p>
                                </div>

                                <!-- 3. Reference Screenshot Upload -->
                                <div>
                                    <label for="screenshot" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        3. Reference Screenshot <span class="text-xs font-normal text-slate-400">(Optional, Max 2MB)</span>
                                    </label>

                                    <div x-data="{ dragging: false }"
                                         @dragenter.prevent="dragging = true"
                                         @dragover.prevent="dragging = true"
                                         @dragleave.prevent="dragging = false"
                                         @drop.prevent="dragging = false"
                                         :class="dragging ? 'border-[#F37021] bg-orange-50/50' : 'border-slate-300 bg-white'"
                                         class="relative flex flex-col items-center justify-center p-4 border-2 border-dashed rounded-xl hover:border-[#F37021] hover:bg-orange-50/30 transition cursor-pointer text-center">

                                        <input type="file"
                                               id="screenshot"
                                               wire:model="screenshot"
                                               accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

                                        <svg class="w-7 h-7 text-[#004B87] mb-1.5" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-xs font-medium text-slate-700">
                                            <span class="text-[#F37021] font-semibold">Click to attach</span> or drag
                                            &amp; drop screenshot
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">PNG, WEBP, JPG, JPEG up to 2MB</p>
                                    </div>

                                    <!-- Uploading Indicator -->
                                    <div wire:loading wire:target="screenshot"
                                         class="mt-2 text-xs font-medium text-[#004B87]">
                                        Uploading screenshot...
                                    </div>

                                    <!-- Live Screenshot Preview Card -->
                                    @if ($screenshot && ! $errors->has('screenshot'))
                                        <div class="mt-3 p-2.5 bg-white rounded-xl border border-slate-200 shadow-sm">
                                            <div class="flex items-center gap-3">
                                                @if (method_exists($screenshot, 'isPreviewable') && $screenshot->isPreviewable())
                                                    <img src="{{ $screenshot->temporaryUrl() }}"
                                                         alt="Screenshot preview"
                                                         class="h-14 w-14 object-cover rounded-lg border border-slate-200 shrink-0">
                                                @endif
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-xs font-semibold text-slate-800 truncate">
                                                        {{ $screenshot->getClientOriginalName() }}
                                                    </p>
                                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                                        {{ number_format($screenshot->getSize() / 1024, 1) }} KB
                                                    </p>
                                                </div>
                                                <button type="button"
                                                        wire:click="removeScreenshot"
                                                        title="Remove screenshot"
                                                        class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    @error('screenshot')
                                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 4. Suggestion Details / Comments -->
                        <div class="md:col-span-2">
                            <div class="flex justify-between items-center mb-1.5">
                                <label for="suggestionDetails" class="block text-sm font-semibold text-slate-700">
                                    4. Suggestion Details / Input Comments <span class="text-[#F37B1D]">*</span>
                                </label>
                                <span class="text-xs font-medium text-slate-400">
                                    {{ mb_strlen($suggestionDetails) }} / 600
                                </span>
                            </div>
                            <textarea id="suggestionDetails"
                                      wire:model.live.debounce.150ms="suggestionDetails"
                                      rows="5"
                                      maxlength="600"
                                      required
                                      placeholder="Write your suggestion or input clearly (e.g., mention exact page/section for spelling mistakes, preferred colors, or feature workflow)..."
                                      @class([
                                          'w-full px-4 py-3 rounded-xl border bg-white text-slate-900 placeholder-slate-400 text-sm transition duration-150 focus:outline-none focus:ring-2 resize-y',
                                          'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('suggestionDetails'),
                                          'border-slate-300 hover:border-[#F37B1D]/70 focus:ring-[#F37B1D]/20 focus:border-[#F37B1D]' => ! $errors->has('suggestionDetails'),
                                      ])></textarea>
                            @error('suggestionDetails')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Form Actions -->
                    <div
                        class="pt-5 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-slate-200/80">
                        <button type="button"
                                wire:click="clearForm"
                                class="w-full sm:w-auto px-6 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 transition">
                            Clear Form
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="submit,screenshot"
                                class="w-full sm:w-auto px-8 py-3 rounded-xl bg-[#F37B1D] text-white text-sm font-semibold shadow-md shadow-[#F37B1D]/30 hover:bg-[#DE690F] active:bg-[#C65A0A] disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-[#F37B1D] focus:ring-offset-2 transition flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="submit">Submit Input &amp; Suggestion</span>
                            <span wire:loading wire:target="submit">Submitting...</span>
                            <svg wire:loading.remove wire:target="submit" class="w-4 h-4 text-white" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        @else
            <!-- Submission Confirmation & Summary View -->
            <div class="p-6 sm:p-10">
                <div class="text-center max-w-md mx-auto mb-8">
                    <div
                        class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gradient-to-br from-[#FFF3E6] via-[#FFF9DB] to-[#E6F0F8] ring-2 ring-[#F37B1D]/40 shadow-sm text-[#0054A6] mb-4">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0054A6] mb-1">
                        Sui Southern Gas Company
                    </span>
                    <h2 class="text-2xl font-bold text-slate-900">Suggestion Submitted!</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Thank you for your valuable input. Your reference ID is
                        <span class="font-bold text-[#F37B1D]">{{ $submissionSummary['ticket_reference'] ?? '' }}</span>.
                    </p>
                </div>

                <!-- Summary Data Card -->
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 sm:p-6 mb-8">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#004B87] mb-4">Submission Summary</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div class="sm:col-span-2 bg-white p-4 rounded-xl border border-slate-200">
                            <dt class="text-xs font-medium text-slate-400">Page</dt>
                            <dd class="mt-1 font-semibold text-slate-800 break-words">{{ $submissionSummary['page'] ?? '' }}</dd>
                        </div>

                        <div class="sm:col-span-2 bg-white p-4 rounded-xl border border-slate-200">
                            <dt class="text-xs font-medium text-slate-400">Suggestion Categories</dt>
                            <dd class="mt-1 font-semibold text-slate-800 break-words">{{ $submissionSummary['categories'] ?? '' }}</dd>
                        </div>

                        <div class="sm:col-span-2 bg-white p-4 rounded-xl border border-slate-200">
                            <dt class="text-xs font-medium text-slate-400">Suggestion Details</dt>
                            <dd class="mt-1 font-semibold text-slate-800 break-words whitespace-pre-line">{{ $submissionSummary['details'] ?? '' }}</dd>
                        </div>

                        <div class="sm:col-span-2 bg-white p-4 rounded-xl border border-slate-200">
                            @if (! empty($submissionSummary['screenshot_url']))
                                <dt class="text-xs font-medium text-slate-400 mb-2">
                                    Attached Reference Screenshot ({{ $submissionSummary['screenshot_name'] }})
                                </dt>
                                <dd>
                                    <img src="{{ $submissionSummary['screenshot_url'] }}"
                                         alt="Attached Reference Screenshot"
                                         class="max-h-56 w-auto rounded-lg border border-slate-200 shadow-sm">
                                </dd>
                            @else
                                <dt class="text-xs font-medium text-slate-400">Reference Screenshot</dt>
                                <dd class="mt-1 text-xs italic text-slate-500">No screenshot attached</dd>
                            @endif
                        </div>
                    </dl>
                </div>

                <div class="flex justify-center">
                    <button type="button"
                            wire:click="submitAnother"
                            class="px-6 py-3 rounded-xl bg-[#004B87] text-white text-sm font-semibold shadow-md shadow-[#004B87]/20 hover:bg-[#003663] focus:outline-none focus:ring-2 focus:ring-[#F37021] focus:ring-offset-2 transition">
                        Submit Another Suggestion
                    </button>
                </div>
            </div>
        @endif

    </main>
</div>
