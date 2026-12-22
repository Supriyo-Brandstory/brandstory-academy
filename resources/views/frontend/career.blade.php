@extends('frontend.partial.app')

@push('styles')
    <style>
        .career-section {
            padding: 80px 0;
            background: #f8f9fc;
        }

        .career-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 35px rgba(17, 24, 39, 0.06);
            max-width: 920px;
            margin: 0 auto;
        }

        .career-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .career-field-full {
            grid-column: 1 / -1;
        }

        .career-label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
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
            height: 48px;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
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
            padding-right: 40px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234b5563' viewBox='0 0 16 16'%3E%3Cpath d='M4.646 6.646a.5.5 0 0 1 .708 0L8 9.293l2.646-2.647a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
        }

        .career-phone-group {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .career-phone-code {
            width: 115px;
            flex-shrink: 0;
        }

        .career-textarea {
            width: 100%;
            min-height: 110px;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            resize: vertical;
        }

        .career-file-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            padding: 16px;
            background: #f9fafb;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .career-file-box:hover {
            border-color: #6b21a8;
            background: #faf5ff;
        }

        .career-file-box input[type="file"] {
            width: 100%;
            font-size: 14px;
        }

        .career-file-hint {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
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
                padding: 24px 18px;
            }

            .career-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="career-section">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="text-violet fw-700 poppins-bold">CAREERS</h1>
                <p class="fs-16 poppins-regular text-muted">Join BrandStory Academy and help shape the next generation of digital marketing leaders.</p>
            </div>

            <div class="career-card">
                <h4 class="text-blue fs-24 fw-500 text-center mb-2">Apply Now</h4>
                <p class="text-center text-muted mb-4">Fill out the form below and attach your resume (Max 10MB).</p>

                <form id="careerApplicationForm" action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Honeypot anti-spam field --}}
                    <div class="career-honeypot" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <input type="hidden" name="page_url" value="{{ url()->current() }}">

                    <div class="career-grid">
                        <div>
                            <label for="career_full_name" class="career-label">Full Name <span class="req">*</span></label>
                            <input type="text" id="career_full_name" name="full_name" class="career-input" placeholder="Enter your full name" required>
                        </div>

                        <div>
                            <label for="career_email" class="career-label">Email Address <span class="req">*</span></label>
                            <input type="email" id="career_email" name="email" class="career-input" placeholder="you@example.com" required>
                        </div>

                        <div>
                            <label for="career_phone" class="career-label">Phone Number <span class="req">*</span></label>
                            <div class="career-phone-group">
                                <select name="phone_country_code" class="career-select career-phone-code" aria-label="Country Code" required>
                                    <option value="+91" selected>+91 (IN)</option>
                                    <option value="+971">+971 (AE)</option>
                                    <option value="+1">+1 (US)</option>
                                    <option value="+44">+44 (UK)</option>
                                    <option value="+65">+65 (SG)</option>
                                    <option value="+61">+61 (AU)</option>
                                </select>
                                <input type="tel" id="career_phone" name="phone" class="career-input" placeholder="9876543210" pattern="[0-9\s\-()]+" required>
                            </div>
                        </div>

                        <div>
                            <label for="career_nationality" class="career-label">Nationality <span class="req">*</span></label>
                            <select id="career_nationality" name="nationality" class="career-select" required>
                                <option value="">Select Nationality</option>
                                <option value="India" selected>India</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="United States">United States</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Singapore">Singapore</option>
                                <option value="Australia">Australia</option>
                                <option value="Canada">Canada</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="career_position" class="career-label">Position Applied For <span class="req">*</span></label>
                            <select id="career_position" name="position" class="career-select" required>
                                <option value="">Select Position</option>
                                <option value="Digital Marketing Trainer">Digital Marketing Trainer</option>
                                <option value="SEO Specialist / Mentor">SEO Specialist / Mentor</option>
                                <option value="Performance Marketing Mentor">Performance Marketing Mentor</option>
                                <option value="Academic Counselor">Academic Counselor</option>
                                <option value="Content & Social Media Strategist">Content & Social Media Strategist</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="career_experience" class="career-label">Total Experience <span class="req">*</span></label>
                            <select id="career_experience" name="experience" class="career-select" required>
                                <option value="">Select Experience</option>
                                <option value="Fresher (0-1 Years)">Fresher (0-1 Years)</option>
                                <option value="1-3 Years">1-3 Years</option>
                                <option value="3-5 Years">3-5 Years</option>
                                <option value="5-8 Years">5-8 Years</option>
                                <option value="8+ Years">8+ Years</option>
                            </select>
                        </div>

                        <div>
                            <label for="career_current_company" class="career-label">Current Company</label>
                            <input type="text" id="career_current_company" name="current_company" class="career-input" placeholder="Current organization (optional)">
                        </div>

                        <div>
                            <label for="career_notice_period" class="career-label">Notice Period</label>
                            <select id="career_notice_period" name="notice_period" class="career-select">
                                <option value="">Select Notice Period</option>
                                <option value="Immediate">Immediate</option>
                                <option value="15 Days">15 Days</option>
                                <option value="30 Days">30 Days</option>
                                <option value="60 Days">60 Days</option>
                                <option value="90 Days">90 Days</option>
                            </select>
                        </div>

                        <div class="career-field-full">
                            <label for="career_portfolio_url" class="career-label">LinkedIn / Portfolio URL</label>
                            <input type="url" id="career_portfolio_url" name="portfolio_url" class="career-input" placeholder="https://linkedin.com/in/yourprofile">
                        </div>

                        <div>
                            <label for="career_resume" class="career-label">Upload Resume <span class="req">*</span></label>
                            <div class="career-file-box">
                                <input type="file" id="career_resume" name="resume" accept=".pdf,.doc,.docx" required>
                                <span class="career-file-hint">Accepted: PDF, DOC, DOCX (Max 10MB)</span>
                            </div>
                        </div>

                        <div>
                            <label for="career_additional_documents" class="career-label">Additional Documents</label>
                            <div class="career-file-box">
                                <input type="file" id="career_additional_documents" name="additional_documents" accept=".pdf,.doc,.docx,.zip">
                                <span class="career-file-hint">Optional: PDF, DOC, DOCX, ZIP (Max 10MB)</span>
                            </div>
                        </div>

                        <div class="career-field-full">
                            <label for="career_cover_letter" class="career-label">Cover Letter / Message</label>
                            <textarea id="career_cover_letter" name="cover_letter" class="career-textarea" placeholder="Tell us briefly about your experience and why you want to join..."></textarea>
                        </div>

                        <div class="career-field-full mt-2">
                            <button type="submit" class="career-submit-btn w-100 bg-violet">Submit Application</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('careerApplicationForm');
            if (!form) return;

            const maxFileBytes = 10 * 1024 * 1024; // 10MB

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const resumeInput = form.querySelector('input[name="resume"]');
                const additionalInput = form.querySelector('input[name="additional_documents"]');

                if (resumeInput && resumeInput.files[0] && resumeInput.files[0].size > maxFileBytes) {
                    Swal.fire({ icon: 'error', title: 'File Too Large', text: 'Resume must be 10MB or smaller.' });
                    return;
                }
                if (additionalInput && additionalInput.files[0] && additionalInput.files[0].size > maxFileBytes) {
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
                        try { data = raw ? JSON.parse(raw) : {}; } catch (err) { data = { status: 'error', message: 'Unexpected server response.' }; }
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
                        } else {
                            let errorText = '';
                            if (data.errors) {
                                for (const key in data.errors) {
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
