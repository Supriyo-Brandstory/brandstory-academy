@push('styles')
    <style>
        .career-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 10px 35px rgba(17, 24, 39, 0.06);
        }

        .career-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .career-field-full {
            grid-column: 1 / -1;
        }

        .career-label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            color: #1f2937;
            font-size: 14px;
        }

        .career-label .req {
            color: #dc2626;
            margin-left: 2px;
        }

        .career-input,
        .career-select {
            width: 100%;
            height: 46px;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background-color: #ffffff;
            color: #111827;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .career-input:focus,
        .career-select:focus,
        .career-textarea:focus {
            outline: none;
            border-color: #6b21a8;
            box-shadow: 0 0 0 3px rgba(107, 33, 168, 0.12);
        }

        .career-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 38px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234b5563' viewBox='0 0 16 16'%3E%3Cpath d='M4.646 6.646a.5.5 0 0 1 .708 0L8 9.293l2.646-2.647a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        .career-phone-group {
            display: flex;
            gap: 8px;
            align-items: stretch;
        }

        .career-phone-code {
            width: 120px;
            flex-shrink: 0;
        }

        .career-textarea {
            width: 100%;
            min-height: 96px;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
        }

        .career-file-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            padding: 14px;
            background: #f9fafb;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .career-file-box:hover {
            border-color: #6b21a8;
            background: #faf5ff;
        }

        .career-file-box input[type="file"] {
            width: 100%;
            font-size: 13px;
        }

        .career-file-hint {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
        }

        .career-field-error {
            display: block;
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
            min-height: 16px;
        }

        .career-honeypot {
            position: absolute;
            left: -9999px;
            opacity: 0;
            height: 0;
            width: 0;
            pointer-events: none;
        }

        .career-submit-btn {
            height: 50px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .career-submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        @media (max-width: 767px) {
            .career-card {
                padding: 22px 16px;
            }

            .career-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

<div class="career-card">
    <h4 class="text-blue fs-24 fw-500 text-center mb-1">
        {{ isset($job) ? 'Apply for ' . $job->title : 'Apply Now' }}
    </h4>
    <p class="text-center text-muted mb-4">Fill out your details below and upload your resume (Max 10MB).</p>

    <form id="careerApplicationForm" action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Honeypot anti-spam field --}}
        <div class="career-honeypot" aria-hidden="true">
            <label for="website_url">Website</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <input type="hidden" name="page_url" value="{{ url()->current() }}">
        @if (isset($job))
            <input type="hidden" name="career_job_id" value="{{ $job->id }}">
        @endif

        <div class="career-grid">
            {{-- 1. Full Name --}}
            <div>
                <label for="career_full_name" class="career-label">Full Name <span class="req">*</span></label>
                <input type="text" id="career_full_name" name="full_name" class="career-input" placeholder="Enter your full name" required>
                <span class="career-field-error" data-error-for="full_name"></span>
            </div>

            {{-- 2. Mobile Phone --}}
            <div>
                <label for="career_phone" class="career-label">Mobile Phone <span class="req">*</span></label>
                <div class="career-phone-group">
                    <input type="hidden" name="phone_country_iso" id="phone_country_iso" value="IN">
                    <select name="phone_country_code" id="phone_country_code" class="career-select career-phone-code" aria-label="Country Code" required>
                        <option value="+91" data-iso="IN" selected>+91 (IN)</option>
                        <option value="+971" data-iso="AE">+971 (AE)</option>
                        <option value="+1" data-iso="US">+1 (US)</option>
                        <option value="+44" data-iso="GB">+44 (UK)</option>
                        <option value="+65" data-iso="SG">+65 (SG)</option>
                        <option value="+61" data-iso="AU">+61 (AU)</option>
                        <option value="+1" data-iso="CA">+1 (CA)</option>
                    </select>
                    <input type="tel" id="career_phone" name="phone" class="career-input" placeholder="9876543210" pattern="[0-9\s\-()]+" required>
                </div>
                <span class="career-field-error" data-error-for="phone"></span>
            </div>

            {{-- 3. Email --}}
            <div>
                <label for="career_email" class="career-label">Email <span class="req">*</span></label>
                <input type="email" id="career_email" name="email" class="career-input" placeholder="you@example.com" required>
                <span class="career-field-error" data-error-for="email"></span>
            </div>

            {{-- 4. Gender --}}
            <div>
                <label for="career_gender" class="career-label">Gender <span class="req">*</span></label>
                <select id="career_gender" name="gender" class="career-select" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                </select>
                <span class="career-field-error" data-error-for="gender"></span>
            </div>

            {{-- 5. Nationality --}}
            <div>
                <label for="career_nationality" class="career-label">Nationality</label>
                <input type="hidden" name="nationality_code" id="nationality_code" value="IN">
                <select id="career_nationality" name="nationality" class="career-select">
                    <option value="">Select Country</option>
                    <option value="India" data-code="IN" selected>India</option>
                    <option value="United Arab Emirates" data-code="AE">United Arab Emirates</option>
                    <option value="United States" data-code="US">United States</option>
                    <option value="United Kingdom" data-code="GB">United Kingdom</option>
                    <option value="Singapore" data-code="SG">Singapore</option>
                    <option value="Australia" data-code="AU">Australia</option>
                    <option value="Canada" data-code="CA">Canada</option>
                    <option value="Germany" data-code="DE">Germany</option>
                    <option value="Saudi Arabia" data-code="SA">Saudi Arabia</option>
                </select>
                <span class="career-field-error" data-error-for="nationality"></span>
            </div>

            {{-- 8. Date of Birth --}}
            <div>
                <label for="career_dob" class="career-label">Date of Birth</label>
                <input type="date" id="career_dob" name="date_of_birth" class="career-input" max="{{ date('Y-m-d', strtotime('-1 day')) }}">
                <span class="career-field-error" data-error-for="date_of_birth"></span>
            </div>

            {{-- 6. Resume --}}
            <div>
                <label for="career_resume" class="career-label">Resume <span class="req">*</span></label>
                <div class="career-file-box">
                    <input type="file" id="career_resume" name="resume" accept=".doc,.pdf,.docx,.rtf,.odt" required>
                    <span class="career-file-hint">Accepted: DOC, PDF, DOCX, RTF, ODT (Max 10MB)</span>
                </div>
                <span class="career-field-error" data-error-for="resume"></span>
            </div>

            {{-- 7. Additional Documents --}}
            <div>
                <label for="career_additional_documents" class="career-label">Additional Documents</label>
                <div class="career-file-box">
                    <input type="file" id="career_additional_documents" name="additional_documents" accept=".doc,.pdf,.docx,.rtf,.odt,.jpg,.jpeg,.png,.webp,.zip">
                    <span class="career-file-hint">Optional: DOC, PDF, DOCX, Images, ZIP (Max 10MB)</span>
                </div>
                <span class="career-field-error" data-error-for="additional_documents"></span>
            </div>

            {{-- 9. Experience – Years --}}
            <div>
                <label for="career_exp_years" class="career-label">Experience – Years</label>
                <input type="number" id="career_exp_years" name="experience_years" class="career-input" min="0" max="60" placeholder="e.g. 2">
                <span class="career-field-error" data-error-for="experience_years"></span>
            </div>

            {{-- 10. Experience – Months --}}
            <div>
                <label for="career_exp_months" class="career-label">Experience – Months</label>
                <input type="number" id="career_exp_months" name="experience_months" class="career-input" min="0" max="11" placeholder="e.g. 6">
                <span class="career-field-error" data-error-for="experience_months"></span>
            </div>

            {{-- 11. Current Salary (INR) --}}
            <div>
                <label for="career_current_salary" class="career-label">Current Salary (INR)</label>
                <input type="number" id="career_current_salary" name="current_salary" class="career-input" min="0" step="any" placeholder="e.g. 450000">
                <span class="career-field-error" data-error-for="current_salary"></span>
            </div>

            {{-- 12. Expected Salary (INR) --}}
            <div>
                <label for="career_expected_salary" class="career-label">Expected Salary (INR)</label>
                <input type="number" id="career_expected_salary" name="expected_salary" class="career-input" min="0" step="any" placeholder="e.g. 600000">
                <span class="career-field-error" data-error-for="expected_salary"></span>
            </div>

            {{-- 13. Available To Join (in days) --}}
            <div>
                <label for="career_join_days" class="career-label">Available To Join (in days)</label>
                <input type="number" id="career_join_days" name="available_to_join_days" class="career-input" min="0" max="365" placeholder="e.g. 15">
                <span class="career-field-error" data-error-for="available_to_join_days"></span>
            </div>

            {{-- 14. Current Location --}}
            <div>
                <label for="career_location" class="career-label">Current Location</label>
                <input type="text" id="career_location" name="current_location" class="career-input" placeholder="e.g. Bengaluru, India">
                <span class="career-field-error" data-error-for="current_location"></span>
            </div>

            {{-- 15. Experience Details --}}
            <div class="career-field-full">
                <label for="career_experience_details" class="career-label">Experience Details</label>
                <textarea id="career_experience_details" name="experience_details" class="career-textarea" placeholder="Briefly describe your past roles, responsibilities, and achievements..."></textarea>
                <span class="career-field-error" data-error-for="experience_details"></span>
            </div>

            {{-- 16. Education Details --}}
            <div class="career-field-full">
                <label for="career_education_details" class="career-label">Education Details</label>
                <textarea id="career_education_details" name="education_details" class="career-textarea" placeholder="Highest qualification, university/college, and graduation year..."></textarea>
                <span class="career-field-error" data-error-for="education_details"></span>
            </div>

            {{-- 17. Skills --}}
            <div class="career-field-full">
                <label for="career_skills" class="career-label">Skills</label>
                <textarea id="career_skills" name="skills" class="career-textarea" placeholder="List your key skills (e.g. SEO, Google Ads, Meta Ads, Content Strategy)..."></textarea>
                <span class="career-field-error" data-error-for="skills"></span>
            </div>

            <div class="career-field-full mt-2">
                <button type="submit" class="career-submit-btn w-100 bg-violet">Submit Application</button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('careerApplicationForm');
            if (!form) return;

            const phoneCodeSelect = document.getElementById('phone_country_code');
            const phoneIsoInput = document.getElementById('phone_country_iso');
            if (phoneCodeSelect && phoneIsoInput) {
                phoneCodeSelect.addEventListener('change', function() {
                    const selected = this.options[this.selectedIndex];
                    phoneIsoInput.value = selected ? (selected.getAttribute('data-iso') || 'IN') : 'IN';
                });
            }

            const nationalitySelect = document.getElementById('career_nationality');
            const nationalityCodeInput = document.getElementById('nationality_code');
            if (nationalitySelect && nationalityCodeInput) {
                nationalitySelect.addEventListener('change', function() {
                    const selected = this.options[this.selectedIndex];
                    nationalityCodeInput.value = selected ? (selected.getAttribute('data-code') || '') : '';
                });
            }

            function clearFieldErrors() {
                form.querySelectorAll('.career-field-error').forEach(el => {
                    el.textContent = '';
                });
            }

            function setFieldError(field, message) {
                const el = form.querySelector('.career-field-error[data-error-for="' + field + '"]');
                if (el) {
                    el.textContent = message;
                }
            }

            const maxFileBytes = 10 * 1024 * 1024; // 10MB

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                clearFieldErrors();

                const resumeInput = form.querySelector('input[name="resume"]');
                const additionalInput = form.querySelector('input[name="additional_documents"]');

                if (resumeInput && resumeInput.files[0] && resumeInput.files[0].size > maxFileBytes) {
                    setFieldError('resume', 'Resume must be 10MB or smaller.');
                    Swal.fire({ icon: 'error', title: 'File Too Large', text: 'Resume must be 10MB or smaller.' });
                    return;
                }

                if (additionalInput && additionalInput.files[0] && additionalInput.files[0].size > maxFileBytes) {
                    setFieldError('additional_documents', 'Additional documents must be 10MB or smaller.');
                    Swal.fire({ icon: 'error', title: 'File Too Large', text: 'Additional documents must be 10MB or smaller.' });
                    return;
                }

                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Submitting...';
                }

                const formData = new FormData(form);
                const csrfInput = form.querySelector('input[name="_token"]');

                fetch(form.getAttribute('action') || '/careers/apply', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfInput ? csrfInput.value : '',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData
                    })
                    .then(async response => {
                        const raw = await response.text();
                        let data = {};
                        try {
                            data = raw ? JSON.parse(raw) : {};
                        } catch (err) {
                            data = { status: 'error', message: 'Unexpected server response (' + response.status + ').' };
                        }
                        return { ok: response.ok, data: data };
                    })
                    .then(({ ok, data }) => {
                        if (ok && data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Application Submitted!',
                                text: data.message || 'Your career application has been submitted successfully!',
                                confirmButtonColor: '#3085d6',
                            });
                            form.reset();
                            if (phoneIsoInput) phoneIsoInput.value = 'IN';
                            if (nationalityCodeInput) nationalityCodeInput.value = 'IN';
                        } else {
                            let errorText = '';
                            if (data.errors) {
                                for (const key in data.errors) {
                                    const msg = data.errors[key].join(' ');
                                    setFieldError(key, msg);
                                    errorText += data.errors[key].join('<br>') + '<br>';
                                }
                            } else {
                                errorText = data.message || 'Something went wrong! Please try again.';
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                html: errorText,
                                confirmButtonColor: '#d33',
                            });
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong while submitting your application.',
                        });
                    })
                    .finally(() => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }
                    });
            });
        });
    </script>
@endpush
