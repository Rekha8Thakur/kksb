<x-frontend-layout>
    @php
        $step1Fields = ['name', 'phone', 'email', 'city', 'internship_interest', 'internship_other', 'expected_stipend'];
        $step2Fields = ['skill_level', 'software_tools', 'internship_duration', 'work_onsite_solan', 'joining_availability', 'joining_other', 'resume', 'portfolio_url', 'why_join'];
        $initialStep = 1;
        if ($errors->any()) {
            if (!$errors->hasAny($step1Fields) && $errors->hasAny($step2Fields)) {
                $initialStep = 2;
            } elseif (!$errors->hasAny($step1Fields) && !$errors->hasAny($step2Fields) && $errors->has('declaration_accepted')) {
                $initialStep = 3;
            }
        }
    @endphp
    <div class="min-h-screen bg-[#FAFAFA] py-12">
        <div class="max-w-3xl mx-auto px-6">

            <!-- Breadcrumbs -->
            <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-6">
                <a href="{{ route('join-us') }}" class="hover:text-[#FF6A00] transition">Join Us</a>
                <span>&mdash;</span>
                <span class="text-gray-900">Internship Application</span>
            </nav>

            <!-- Header -->
            <div class="bg-white border border-gray-150 rounded-3xl p-8 shadow-sm space-y-4 mb-8">
                <div class="w-12 h-12 bg-[#FF6A00]/10 rounded-full flex items-center justify-center text-[#FF6A00]">
                    <i data-lucide="sparkles" class="w-6 h-6"></i>
                </div>
                <div class="space-y-2">
                    <h1 class="text-3xl font-black text-[#111111] tracking-tight">Internship Application Form</h1>
                    <p class="text-sm font-semibold text-[#FF6A00] uppercase tracking-wider">KKSB STUDIOS</p>
                    <p class="text-sm text-gray-600 leading-relaxed pt-1">
                        Start your creative journey with KKSB STUDIOS. Learn, create and grow with us.
                    </p>
                    <p class="text-xs text-gray-500 pt-1">
                        <span class="text-red-500 font-bold">*</span> Fields marked with <span class="text-red-500 font-bold">*</span> are required.
                    </p>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success') && !session('error') && !$errors->any())
                <div role="status" aria-live="polite" class="bg-white border-2 border-[#FF6A00]/30 rounded-3xl p-6 sm:p-8 shadow-sm mb-8 flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-full bg-[#FF6A00]/10 text-[#FF6A00] flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                    <div class="space-y-2">
                        <h2 class="text-base font-bold text-[#111111]">Application Received</h2>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ session('success') }}</p>
                        <div class="pt-1">
                            <a href="{{ route('join-us') }}" class="inline-flex items-center text-xs font-bold text-[#FF6A00] hover:underline uppercase tracking-wider">
                                &larr; Back to Careers &amp; Internships
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Backend Error / Validation Summary -->
            @if(session('error') || $errors->any())
                <div role="alert" aria-live="assertive" class="bg-red-50 border border-red-200 rounded-3xl p-6 mb-8 space-y-2">
                    <div class="flex items-center space-x-2 text-red-700 font-bold text-sm">
                        <i data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0"></i>
                        <span>{{ session('error') ?? 'Please review the highlighted fields below and try again.' }}</span>
                    </div>
                    @if($errors->any())
                        <ul class="list-disc list-inside text-xs text-red-600 space-y-1 pl-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <!-- Form -->
            <form method="POST"
                  action="{{ route('join-internship.store') }}"
                  enctype="multipart/form-data"
                  class="space-y-8"
                  x-data="{
                      step: {{ $initialStep }},
                      maxStep: 3,
                      internshipInterest: @js(old('internship_interest', '')),
                      stipendOpenToDiscussion: {{ old('stipend_open_to_discussion') ? 'true' : 'false' }},
                      joiningAvailability: @js(old('joining_availability', '')),
                      whyJoin: @js(old('why_join', '')),
                      resumeName: '',
                      resumeSizeLabel: '',
                      resumeError: '',
                      whyJoinError: '',
                      submitting: false,
                      get wordCount() {
                          const trimmed = (this.whyJoin || '').trim();
                          if (!trimmed) return 0;
                          return trimmed.split(/\s+/).filter(Boolean).length;
                      },
                      validateResume(event) {
                          const input = event.target;
                          const file = input.files && input.files[0];
                          this.resumeError = '';
                          this.resumeName = '';
                          this.resumeSizeLabel = '';
                          input.setCustomValidity('');

                          if (!file) {
                              return true;
                          }

                          const allowedExtensions = ['pdf', 'doc', 'docx'];
                          const ext = (file.name.split('.').pop() || '').toLowerCase();
                          const maxBytes = 5 * 1024 * 1024;

                          if (!allowedExtensions.includes(ext)) {
                              this.resumeError = 'Invalid file format. Please upload a PDF, DOC, or DOCX file.';
                              input.setCustomValidity(this.resumeError);
                              return false;
                          }

                          if (file.size > maxBytes) {
                              this.resumeError = 'File size exceeds 5 MB. Please upload a file smaller than 5 MB.';
                              input.setCustomValidity(this.resumeError);
                              return false;
                          }

                          this.resumeName = file.name;
                          const sizeKb = file.size / 1024;
                          this.resumeSizeLabel = sizeKb >= 1024
                              ? (sizeKb / 1024).toFixed(2) + ' MB'
                              : Math.max(1, Math.round(sizeKb)) + ' KB';
                          return true;
                      },
                      validateStep(stepNum) {
                          const container = document.getElementById('step-container-' + stepNum);
                          if (!container) return true;

                          if (stepNum === 2) {
                              const resumeInput = container.querySelector('#resume');
                              if (resumeInput && !this.validateResume({ target: resumeInput })) {
                                  resumeInput.reportValidity();
                                  return false;
                              }

                              const whyJoinEl = container.querySelector('#why_join');
                              if (whyJoinEl) {
                                  if (this.wordCount > 100) {
                                      this.whyJoinError = 'Please keep your answer within 100 words.';
                                      whyJoinEl.setCustomValidity(this.whyJoinError);
                                      whyJoinEl.reportValidity();
                                      return false;
                                  } else {
                                      this.whyJoinError = '';
                                      whyJoinEl.setCustomValidity('');
                                  }
                              }
                          }

                          const inputs = container.querySelectorAll('input, select, textarea');
                          for (let i = 0; i < inputs.length; i++) {
                              const input = inputs[i];
                              if (!input.checkValidity()) {
                                  input.reportValidity();
                                  return false;
                              }
                          }
                          return true;
                      },
                      nextStep() {
                          if (this.validateStep(this.step)) {
                              if (this.step < this.maxStep) {
                                  this.step++;
                                  window.scrollTo({ top: 0, behavior: 'smooth' });
                              }
                          }
                      },
                      prevStep() {
                          if (this.step > 1) {
                              this.step--;
                              window.scrollTo({ top: 0, behavior: 'smooth' });
                          }
                      },
                      goToStep(targetStep) {
                          if (targetStep < this.step) {
                              this.step = targetStep;
                              window.scrollTo({ top: 0, behavior: 'smooth' });
                          } else if (targetStep > this.step) {
                              for (let s = this.step; s < targetStep; s++) {
                                  if (!this.validateStep(s)) {
                                      return;
                                  }
                              }
                              this.step = targetStep;
                              window.scrollTo({ top: 0, behavior: 'smooth' });
                          }
                      },
                      submitForm() {
                          if (this.submitting) {
                              return;
                          }

                          for (let s = 1; s <= this.maxStep; s++) {
                              if (!this.validateStep(s)) {
                                  this.step = s;
                                  this.$nextTick(() => {
                                      this.validateStep(s);
                                  });
                                  return;
                              }
                          }

                          this.submitting = true;
                          this.$el.submit();
                      }
                  }"
                  @submit.prevent="submitForm">
                @csrf

                <!-- Honeypot Bot Protection -->
                <div style="display: none;" aria-hidden="true">
                    <input type="text" name="honeypot" value="" tabindex="-1" autocomplete="off">
                </div>

                <!-- Step Navigation Tabs -->
                <div class="bg-white border border-gray-150 rounded-3xl p-6 shadow-sm mb-8">
                    <div class="grid grid-cols-3 gap-2 md:gap-4">
                        <!-- Tab 1 -->
                        <button type="button" @click="goToStep(1)"
                                class="flex flex-col items-center text-center p-3 rounded-2xl transition duration-300 relative group"
                                :class="step === 1 ? 'bg-[#FF6A00]/5 text-[#FF6A00]' : (step > 1 ? 'text-emerald-600 hover:bg-emerald-50/50' : 'text-gray-400 hover:bg-gray-50/50')">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition"
                                 :class="step === 1 ? 'bg-[#FF6A00] text-white shadow-md shadow-[#FF6A00]/25' : (step > 1 ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200')">
                                <template x-if="step > 1">
                                    <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </template>
                                <template x-if="step <= 1">
                                    <span>1</span>
                                </template>
                            </div>
                            <span class="text-[10px] md:text-xs font-bold tracking-wide uppercase">Personal Info</span>
                        </button>

                        <!-- Tab 2 -->
                        <button type="button" @click="goToStep(2)"
                                class="flex flex-col items-center text-center p-3 rounded-2xl transition duration-300 relative group"
                                :class="step === 2 ? 'bg-[#FF6A00]/5 text-[#FF6A00]' : (step > 2 ? 'text-emerald-600 hover:bg-emerald-50/50' : 'text-gray-400 hover:bg-gray-50/50')">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition"
                                 :class="step === 2 ? 'bg-[#FF6A00] text-white shadow-md shadow-[#FF6A00]/25' : (step > 2 ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200')">
                                <template x-if="step > 2">
                                    <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </template>
                                <template x-if="step <= 2">
                                    <span>2</span>
                                </template>
                            </div>
                            <span class="text-[10px] md:text-xs font-bold tracking-wide uppercase">Skills &amp; Availability</span>
                        </button>

                        <!-- Tab 3 -->
                        <button type="button" @click="goToStep(3)"
                                class="flex flex-col items-center text-center p-3 rounded-2xl transition duration-300 relative group"
                                :class="step === 3 ? 'bg-[#FF6A00]/5 text-[#FF6A00]' : 'text-gray-400 hover:bg-gray-50/50'">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition"
                                 :class="step === 3 ? 'bg-[#FF6A00] text-white shadow-md shadow-[#FF6A00]/25' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200')">
                                <span>3</span>
                            </div>
                            <span class="text-[10px] md:text-xs font-bold tracking-wide uppercase">Declaration</span>
                        </button>
                    </div>

                    <!-- Progress Bar indicator -->
                    <div class="w-full bg-gray-100 h-1.5 rounded-full mt-4 overflow-hidden">
                        <div class="bg-[#FF6A00] h-full transition-all duration-500 rounded-full"
                             :style="'width: ' + ((step - 1) / (maxStep - 1) * 100) + '%'"></div>
                    </div>
                </div>

                <!-- Step 1: Personal Information -->
                <section id="step-container-1" aria-labelledby="section-1-heading"
                         x-show="step === 1" x-transition.opacity.duration.300ms
                         class="bg-white border border-gray-150 rounded-3xl p-8 shadow-sm space-y-6"
                         style="display: {{ $initialStep === 1 ? 'block' : 'none' }};">
                    <h2 id="section-1-heading" class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-[#111111] text-white flex items-center justify-center text-xs">1</span>
                        Section 1: Personal Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div class="space-y-2">
                            <label for="name" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required autocomplete="name"
                                   value="{{ old('name') }}"
                                   placeholder="Enter your full name"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('name') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- WhatsApp Number -->
                        <div class="space-y-2">
                            <label for="phone" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                WhatsApp Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="phone" name="phone" required autocomplete="tel"
                                   pattern="[0-9+\-\s()]{7,20}"
                                   title="Enter a valid WhatsApp number (7 to 20 digits)"
                                   value="{{ old('phone') }}"
                                   placeholder="e.g. +91 98765 43210"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('phone') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="space-y-2">
                            <label for="email" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" required autocomplete="email"
                                   value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('email') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Current City / Location -->
                        <div class="space-y-2">
                            <label for="city" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Current City / Location <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="city" name="city" required autocomplete="address-level2"
                                   value="{{ old('city') }}"
                                   placeholder="e.g. Solan, Himachal Pradesh"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('city') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Which Internship Are You Interested In? -->
                        <div class="space-y-2 col-span-1 md:col-span-2">
                            <label for="internship_interest" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Which Internship Are You Interested In? <span class="text-red-500">*</span>
                            </label>
                            <select id="internship_interest" name="internship_interest" required x-model="internshipInterest"
                                    class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                                <option value="">Select an internship</option>
                                <option value="Video Editing">Video Editing</option>
                                <option value="Video Editing & Graphic Designing">Video Editing &amp; Graphic Designing</option>
                                <option value="Cinematography & Photography">Cinematography &amp; Photography</option>
                                <option value="Social Media Management + Content Writing & Scriptwriting">Social Media Management + Content Writing &amp; Scriptwriting</option>
                                <option value="Digital Marketing & AI Automation">Digital Marketing &amp; AI Automation</option>
                                <option value="Social Media Management, Digital Marketing & AI Tools">Social Media Management, Digital Marketing &amp; AI Tools</option>
                                <option value="Other (please specify)">Other (please specify)</option>
                            </select>
                            @error('internship_interest') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Conditional Other Internship Specification -->
                        <div class="space-y-2 col-span-1 md:col-span-2"
                             x-show="internshipInterest === 'Other (please specify)'"
                             x-cloak
                             style="display: none;">
                            <label for="internship_other" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Please Specify the Internship <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="internship_other" name="internship_other"
                                   :required="internshipInterest === 'Other (please specify)'"
                                   value="{{ old('internship_other') }}"
                                   placeholder="Specify the internship role you are interested in"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('internship_other') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Expected Monthly Stipend -->
                        <div class="space-y-2 col-span-1 md:col-span-2">
                            <label for="expected_stipend" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Expected Monthly Stipend (₹) <span class="text-red-500" x-show="!stipendOpenToDiscussion">*</span>
                            </label>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <div class="relative flex-1">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-500 pointer-events-none">₹</span>
                                    <input type="number" id="expected_stipend" name="expected_stipend"
                                           min="0" step="1"
                                           :required="!stipendOpenToDiscussion"
                                           value="{{ old('expected_stipend') }}"
                                           placeholder="e.g. 8000"
                                           class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 pl-9 pr-24 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none">per month</span>
                                </div>

                                <label for="stipend_open_to_discussion" class="flex items-center space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl px-4 h-12 cursor-pointer flex-shrink-0">
                                    <input type="checkbox" id="stipend_open_to_discussion" name="stipend_open_to_discussion" value="1"
                                           x-model="stipendOpenToDiscussion"
                                           class="rounded text-[#FF6A00] focus:ring-[#FF6A00]">
                                    <span class="text-sm font-medium text-gray-800 whitespace-nowrap">Open to discussion</span>
                                </label>
                            </div>
                            @error('expected_stipend') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 flex justify-end">
                        <button type="button" @click="nextStep()" class="bg-[#FF6A00] hover:bg-[#E55F00] text-white font-bold h-12 px-8 rounded-xl text-sm transition duration-300 shadow-md shadow-[#FF6A00]/20">
                            Next Step &rarr;
                        </button>
                    </div>
                </section>

                <!-- Step 2: Skills & Availability -->
                <section id="step-container-2" aria-labelledby="section-2-heading"
                         x-show="step === 2" x-transition.opacity.duration.300ms
                         class="bg-white border border-gray-150 rounded-3xl p-8 shadow-sm space-y-6"
                         style="display: {{ $initialStep === 2 ? 'block' : 'none' }};">
                    <h2 id="section-2-heading" class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-[#111111] text-white flex items-center justify-center text-xs">2</span>
                        Section 2: Skills &amp; Availability
                    </h2>

                    <!-- Skill Level -->
                    <fieldset class="space-y-3">
                        <legend class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            What Is Your Current Skill Level? <span class="text-red-500">*</span>
                        </legend>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
                                <label class="flex items-center space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer">
                                    <input type="radio" name="skill_level" value="{{ $level }}" required
                                           {{ old('skill_level') === $level ? 'checked' : '' }}
                                           class="text-[#FF6A00] focus:ring-[#FF6A00]">
                                    <span class="text-sm font-medium text-gray-800">{{ $level }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('skill_level') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </fieldset>

                    <!-- Software or AI Tools -->
                    <div class="space-y-2">
                        <label for="software_tools" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            Which Software or AI Tools Are You Familiar With? <span class="text-red-500">*</span>
                        </label>
                        <p class="text-xs text-gray-500 font-light">
                            Examples include Premiere Pro, Photoshop, Canva and ChatGPT. Type &ldquo;None&rdquo; if new to these tools.
                        </p>
                        <textarea id="software_tools" name="software_tools" rows="3" required
                                  placeholder="List software or AI tools you have worked with..."
                                  class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl p-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition resize-none">{{ old('software_tools') }}</textarea>
                        @error('software_tools') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Internship Duration -->
                    <fieldset class="space-y-3">
                        <legend class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            How Long Would You Like to Intern With Us? <span class="text-red-500">*</span>
                        </legend>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(['3 months', '6 months', 'More than 6 months'] as $duration)
                                <label class="flex items-center space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer">
                                    <input type="radio" name="internship_duration" value="{{ $duration }}" required
                                           {{ old('internship_duration') === $duration ? 'checked' : '' }}
                                           class="text-[#FF6A00] focus:ring-[#FF6A00]">
                                    <span class="text-sm font-medium text-gray-800">{{ $duration }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('internship_duration') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </fieldset>

                    <!-- Work On-Site in Solan -->
                    <fieldset class="space-y-3">
                        <legend class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            Can You Work On-Site in Solan, Himachal Pradesh? <span class="text-red-500">*</span>
                        </legend>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(['Yes', 'No', 'Willing to relocate'] as $onsiteOption)
                                <label class="flex items-center space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer">
                                    <input type="radio" name="work_onsite_solan" value="{{ $onsiteOption }}" required
                                           {{ old('work_onsite_solan') === $onsiteOption ? 'checked' : '' }}
                                           class="text-[#FF6A00] focus:ring-[#FF6A00]">
                                    <span class="text-sm font-medium text-gray-800">{{ $onsiteOption }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('work_onsite_solan') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </fieldset>

                    <!-- When Can You Join? -->
                    <fieldset class="space-y-3">
                        <legend class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            When Can You Join? <span class="text-red-500">*</span>
                        </legend>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach(['Immediately', 'Within 15 days', 'Within 30 days', 'Other'] as $joinOption)
                                <label class="flex items-center space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer">
                                    <input type="radio" name="joining_availability" value="{{ $joinOption }}" required
                                           x-model="joiningAvailability"
                                           class="text-[#FF6A00] focus:ring-[#FF6A00]">
                                    <span class="text-sm font-medium text-gray-800">{{ $joinOption === 'Other' ? 'Other (please specify)' : $joinOption }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('joining_availability') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror

                        <!-- Conditional Other Joining Timeline -->
                        <div class="space-y-2 pt-2" x-show="joiningAvailability === 'Other'" x-cloak style="display: none;">
                            <label for="joining_other" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                                Please Specify When You Can Join <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="joining_other" name="joining_other"
                                   :required="joiningAvailability === 'Other'"
                                   value="{{ old('joining_other') }}"
                                   placeholder="e.g. After university exams in June"
                                   class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                            @error('joining_other') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </fieldset>

                    <!-- Upload Your Resume -->
                    <div class="space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <label for="resume" class="text-xs font-bold text-gray-700 uppercase tracking-wide">
                                Upload Your Resume <span class="text-red-500">*</span>
                            </label>
                            <span class="text-xs text-gray-500 font-medium">
                                PDF, DOC or DOCX &bull; Maximum file size: 5 MB
                            </span>
                        </div>
                        <input type="file" id="resume" name="resume" required accept=".pdf,.doc,.docx"
                               @change="validateResume($event)"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#FF6A00]/10 file:text-[#FF6A00] hover:file:bg-[#FF6A00]/20 file:cursor-pointer cursor-pointer border border-dashed border-gray-300 rounded-xl p-4 bg-[#FAFAFA]">
                        <p x-show="resumeName && !resumeError" x-cloak class="text-xs text-gray-600 font-medium" style="display: none;">
                            Selected: <span class="font-semibold text-gray-900" x-text="resumeName"></span> (<span x-text="resumeSizeLabel"></span>)
                        </p>
                        <p x-show="resumeError" x-cloak class="text-xs text-red-500 font-semibold" x-text="resumeError" style="display: none;"></p>
                        @error('resume') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Portfolio / Work Samples (Optional) -->
                    <div class="space-y-2">
                        <label for="portfolio_url" class="text-xs font-bold text-gray-700 uppercase tracking-wide block">
                            Portfolio / Work Samples (Optional)
                        </label>
                        <p class="text-xs text-gray-500 font-light">
                            Paste a link to Instagram, Behance, Google Drive or your portfolio.
                        </p>
                        <input type="url" id="portfolio_url" name="portfolio_url"
                               value="{{ old('portfolio_url') }}"
                               placeholder="https://..."
                               class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl h-12 px-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition">
                        @error('portfolio_url') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Why Do You Want to Join KKSB STUDIOS? -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label for="why_join" class="text-xs font-bold text-gray-700 uppercase tracking-wide">
                                Why Do You Want to Join KKSB STUDIOS? <span class="text-red-500">*</span>
                            </label>
                            <span class="text-xs font-semibold"
                                  :class="wordCount > 100 ? 'text-red-500' : 'text-gray-400'"
                                  x-text="wordCount + ' / 100 words'"></span>
                        </div>
                        <textarea id="why_join" name="why_join" rows="4" required
                                  x-model="whyJoin"
                                  @input="if (wordCount <= 100) { whyJoinError = ''; $el.setCustomValidity(''); }"
                                  placeholder="Share your motivation, creative interests, and what you hope to learn (maximum 100 words)..."
                                  class="w-full bg-[#FAFAFA] border border-gray-200 rounded-xl p-4 text-sm text-gray-900 focus:border-[#FF6A00] focus:bg-white outline-none transition resize-none"></textarea>
                        <p x-show="wordCount > 100 || whyJoinError" x-cloak class="text-xs text-red-500 font-semibold" style="display: none;">
                            Please keep your response within 100 words.
                        </p>
                        @error('why_join') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 flex justify-between items-center">
                        <button type="button" @click="prevStep()" class="border border-gray-300 hover:border-gray-400 text-gray-700 font-semibold h-12 px-6 rounded-xl text-sm transition">
                            &larr; Previous
                        </button>
                        <button type="button" @click="nextStep()" class="bg-[#FF6A00] hover:bg-[#E55F00] text-white font-bold h-12 px-8 rounded-xl text-sm transition duration-300 shadow-md shadow-[#FF6A00]/20">
                            Next Step &rarr;
                        </button>
                    </div>
                </section>

                <!-- Step 3: Applicant Declaration -->
                <section id="step-container-3" aria-labelledby="section-3-heading"
                         x-show="step === 3" x-transition.opacity.duration.300ms
                         class="bg-white border border-gray-150 rounded-3xl p-8 shadow-sm space-y-6"
                         style="display: {{ $initialStep === 3 ? 'block' : 'none' }};">
                    <h2 id="section-3-heading" class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-[#111111] text-white flex items-center justify-center text-xs">3</span>
                        Section 3: Applicant Declaration
                    </h2>

                    <div class="space-y-2">
                        <label for="declaration_accepted" class="flex items-start space-x-3 bg-[#FAFAFA] hover:bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer">
                            <input type="checkbox" id="declaration_accepted" name="declaration_accepted" value="1" required
                                   {{ old('declaration_accepted') ? 'checked' : '' }}
                                   class="rounded text-[#FF6A00] focus:ring-[#FF6A00] mt-0.5 flex-shrink-0">
                            <span class="text-sm font-medium text-gray-800 leading-relaxed">
                                I confirm that the information provided is accurate and agree to be contacted by KKSB STUDIOS regarding my application. <span class="text-red-500">*</span>
                            </span>
                        </label>
                        @error('declaration_accepted') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 flex justify-between items-center gap-4">
                        <button type="button" @click="prevStep()" class="border border-gray-300 hover:border-gray-400 text-gray-700 font-semibold h-14 px-6 rounded-2xl text-sm transition">
                            &larr; Previous
                        </button>
                        <button type="submit"
                                :disabled="submitting"
                                :class="submitting ? 'opacity-70 cursor-not-allowed' : 'hover:bg-[#E55F00]'"
                                class="flex-1 bg-[#FF6A00] text-white font-bold h-14 rounded-2xl text-sm transition duration-300 shadow-lg shadow-[#FF6A00]/25 flex items-center justify-center">
                            <span x-show="!submitting">Submit Application</span>
                            <span x-show="submitting" x-cloak style="display: none;">Submitting Application...</span>
                        </button>
                    </div>
                </section>
            </form>
        </div>
    </div>
</x-frontend-layout>
