@extends('layouts.appuser')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
        <!-- CSRF Token Input -->
        <input type="hidden" id="csrf_token" value="{{ csrf_token() }}">

        @if ($hasSubmitted)
            <div class="max-w-4xl mx-auto">
                <div
                    class="bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-500 p-8 rounded-xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <h4 class="text-2xl font-bold text-emerald-900">Formulir Telah Dikirim</h4>
                    </div>
                    <p class="text-emerald-800 ml-9">Anda sudah mengirimkan jawaban. Jawaban Anda sedang dalam proses
                        peninjauan.</p>
                </div>
            </div>
        @else
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-8">
                        <h4 class="text-3xl font-bold tracking-tight">Penilaian Mandiri</h4>
                        <p class="text-blue-100 mt-2">Silakan lengkapi semua pertanyaan dengan cermat</p>
                    </div>

                    <div class="p-8">
                        <form id="multiStepForm" class="needs-validation" novalidate>
                            <div
                                class="w-full h-1.5 bg-gradient-to-r from-slate-200 to-slate-300 mb-10 rounded-full overflow-hidden">
                                <div class="progress-bar h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"
                                    style="width: 0%; transition: width 0.3s ease;"></div>
                            </div>

                            <div class="flex justify-between mb-14 gap-3">
                                @foreach ($questions as $cluster => $clusterQuestions)
                                    <div class="step-indicator flex-1 text-center">
                                        <div
                                            class="step-circle w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $loop->first ? 'bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-lg scale-110' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $loop->iteration }}
                                        </div>
                                        <p class="text-xs font-medium text-slate-600 hidden sm:block truncate">
                                            {{ substr($cluster, 0, 12) }}</p>
                                    </div>
                                @endforeach
                            </div>

                            @foreach ($questions as $cluster => $clusterQuestions)
                                <div class="form-step {{ $loop->first ? 'block' : 'hidden' }}"
                                    data-step="{{ $loop->index }}">
                                    <div class="mb-10 pb-6 border-b-3 border-gradient-to-r from-blue-200 to-transparent">
                                        <h5
                                            class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">
                                            {{ $cluster }}</h5>
                                    </div>

                                    @foreach ($clusterQuestions as $question)
                                        <div
                                            class="mb-10 question-container border-l-4 border-gradient-to-b from-blue-400 to-blue-200 pl-6 py-5 bg-gradient-to-r from-blue-50 to-transparent rounded-r-lg hover:shadow-md transition-shadow duration-300">
                                            <label
                                                class="block text-lg font-bold text-slate-800 mb-6">{{ $question->question_text }}</label>

                                            <div class="mb-7">
                                                <label class="block text-sm font-semibold text-slate-700 mb-3">
                                                    Score (1-5)
                                                    <span class="text-rose-600 ml-1">*</span>
                                                </label>
                                                <select
                                                    class="form-select w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-300 hover:border-slate-400"
                                                    name="answers[{{ $question->id }}][score_independent]" required>
                                                    <option value="">Pilih skor...</option>
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <option value="{{ $i }}"
                                                            {{ isset($answers[$question->id]) && $answers[$question->id]->score_independent == $i ? 'selected' : '' }}>
                                                            {{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <div class="invalid-feedback text-rose-600 text-sm mt-2">Pilih skor terlebih
                                                    dahulu</div>
                                            </div>

                                            <div class="mb-7">
                                                <label class="block text-sm font-semibold text-slate-700 mb-3">Supporting
                                                    URL <span class="text-slate-400">(Opsional)</span></label>
                                                <input type="url"
                                                    class="form-control w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-300 hover:border-slate-400"
                                                    name="answers[{{ $question->id }}][url_link]"
                                                    value="{{ isset($answers[$question->id]) ? $answers[$question->id]->url_link : '' }}"
                                                    placeholder="https://example.com">
                                                <div class="invalid-feedback text-rose-600 text-sm mt-2">Masukkan URL yang
                                                    valid</div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="block text-sm font-semibold text-slate-700 mb-3">Deskripsi
                                                    <span class="text-slate-400">(Opsional)</span></label>
                                                <textarea
                                                    class="form-control w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-300 hover:border-slate-400 resize-none"
                                                    name="answers[{{ $question->id }}][answer_text]" rows="4"
                                                    placeholder="Tambahkan catatan atau konteks tambahan...">{{ isset($answers[$question->id]) ? $answers[$question->id]->answer_text : '' }}</textarea>
                                            </div>

                                            <input type="hidden" name="answers[{{ $question->id }}][question_id]"
                                                value="{{ $question->id }}">
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                            <div class="flex justify-between items-center mt-14 pt-8 border-t-2 border-slate-200">
                                <button type="button"
                                    class="btn btn-secondary px-6 py-3 bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white font-semibold rounded-lg transition-all duration-200 shadow-md hidden"
                                    id="prevBtn">
                                    ← Sebelumnya
                                </button>
                                <div></div>
                                <div class="flex gap-3">
                                    <button type="button"
                                        class="btn btn-info px-6 py-3 bg-gradient-to-r from-sky-500 to-blue-500 hover:from-sky-600 hover:to-blue-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg"
                                        id="saveDraftBtn">
                                        💾 Simpan Draft
                                    </button>
                                    <button type="button"
                                        class="btn btn-primary px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg"
                                        id="nextBtn">
                                        Lanjut →
                                    </button>
                                    <button type="submit"
                                        class="btn btn-success px-6 py-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hidden"
                                        id="submitBtn">
                                        ✓ Kirim
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let currentStep = 0;
        const totalSteps = {{ $questions->count() }};

        // Fungsi untuk mendapatkan CSRF token dengan fallback yang aman
        function getCsrfToken() {
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            if (metaToken && metaToken.content) {
                return metaToken.content;
            }

            const inputToken = document.querySelector('#csrf_token');
            if (inputToken && inputToken.value) {
                return inputToken.value;
            }

            console.error('CSRF token tidak ditemukan');
            return '';
        }

        // Fungsi untuk memvalidasi URL
        function isValidUrl(string) {
            if (!string) return true; // URL opsional, empty string dianggap valid
            try {
                const url = new URL(string);
                return url.protocol === 'http:' || url.protocol === 'https:';
            } catch (_) {
                return false;
            }
        }

        // Fungsi untuk membersihkan data sebelum dikirim
        function cleanFormData(data) {
            const cleanedData = {
                answers: data.answers.map(answer => {
                    const cleanedAnswer = {
                        ...answer
                    };

                    // Jika url_link tidak valid atau kosong, set ke null
                    if (!cleanedAnswer.url_link || !isValidUrl(cleanedAnswer.url_link)) {
                        cleanedAnswer.url_link = null;
                    }

                    // Jika answer_text kosong, set ke null
                    if (!cleanedAnswer.answer_text || cleanedAnswer.answer_text.trim() === '') {
                        cleanedAnswer.answer_text = null;
                    }

                    return cleanedAnswer;
                })
            };

            return cleanedData;
        }

        // Fungsi untuk memproses response dengan error handling JSON
        async function processResponse(response) {
            const contentType = response.headers.get('content-type');

            if (contentType && contentType.includes('application/json')) {
                try {
                    return await response.json();
                } catch (jsonError) {
                    console.error('Error parsing JSON:', jsonError);
                    throw new Error('Format data dari server tidak valid');
                }
            } else {
                const text = await response.text();
                console.error('Non-JSON response:', text);

                const errorMatch = text.match(/<title>(.*?)<\/title>/) ||
                    text.match(/<h1>(.*?)<\/h1>/) ||
                    text.match(/<p[^>]*>(.*?)<\/p>/);

                const errorMessage = errorMatch ?
                    `Server error: ${errorMatch[1]}` :
                    'Server mengembalikan respons yang tidak diharapkan';

                throw new Error(errorMessage);
            }
        }

        // Fungsi untuk menampilkan error validasi secara detail
        function displayValidationErrors(errors) {
            let errorMessage = 'Terjadi kesalahan validasi:<br><ul class="text-left">';

            Object.keys(errors).forEach(field => {
                errors[field].forEach(error => {
                    errorMessage += `<li>${error}</li>`;
                });
            });

            errorMessage += '</ul>';

            return errorMessage;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateButtons();
            updateProgress();
            markCompletedSteps();

            // Validasi real-time untuk URL fields
            document.querySelectorAll('input[type="url"]').forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value && !isValidUrl(this.value)) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');

                        // Update atau buat pesan error
                        let feedback = this.parentNode.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback text-rose-600 text-sm mt-2';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent =
                            'Masukkan URL yang valid (contoh: https://example.com)';
                    } else {
                        this.classList.remove('is-invalid');
                        if (this.value) {
                            this.classList.add('is-valid');
                        }
                    }
                });
            });

            document.getElementById('nextBtn').addEventListener('click', function() {
                if (validateStep()) {
                    if (currentStep < totalSteps - 1) {
                        markStepCompleted(currentStep);
                        currentStep++;
                        showStep(currentStep);
                        updateButtons();
                        updateProgress();
                    }
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        html: 'Silakan jawab semua pertanyaan yang diperlukan sebelum melanjutkan. Pastikan URL yang dimasukkan valid.',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Mengerti'
                    });
                }
            });

            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                    updateButtons();
                    updateProgress();
                }
            });

            document.getElementById('saveDraftBtn').addEventListener('click', function() {
                saveDraft();
            });

            document.getElementById('multiStepForm').addEventListener('submit', function(e) {
                e.preventDefault();
                if (validateAllSteps()) {
                    submitForm();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        html: 'Silakan jawab semua pertanyaan yang diperlukan sebelum mengirim. Pastikan URL yang dimasukkan valid.',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Mengerti'
                    });
                }
            });

            document.querySelectorAll('select[required], input[required]').forEach(field => {
                field.addEventListener('change', function() {
                    if (this.value) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
        });

        function showStep(stepNumber) {
            document.querySelectorAll('.form-step').forEach((step, index) => {
                step.classList.remove('block');
                step.classList.add('hidden');
                document.querySelectorAll('.step-circle')[index].classList.remove('bg-gradient-to-br',
                    'from-blue-600', 'to-blue-700', 'text-white', 'shadow-lg', 'scale-110');
                document.querySelectorAll('.step-circle')[index].classList.add('bg-slate-100', 'text-slate-500');
            });

            document.querySelectorAll('.form-step')[stepNumber].classList.remove('hidden');
            document.querySelectorAll('.form-step')[stepNumber].classList.add('block');
            document.querySelectorAll('.step-circle')[stepNumber].classList.remove('bg-slate-100', 'text-slate-500');
            document.querySelectorAll('.step-circle')[stepNumber].classList.add('bg-gradient-to-br', 'from-blue-600',
                'to-blue-700', 'text-white', 'shadow-lg', 'scale-110');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function updateButtons() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            prevBtn.classList.toggle('hidden', currentStep === 0);
            if (currentStep === totalSteps - 1) {
                nextBtn.classList.add('hidden');
                submitBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.remove('hidden');
                submitBtn.classList.add('hidden');
            }
        }

        function updateProgress() {
            const progress = ((currentStep + 1) / totalSteps) * 100;
            document.querySelector('.progress-bar').style.width = `${progress}%`;
        }

        function markStepCompleted(stepIndex) {
            const circle = document.querySelectorAll('.step-circle')[stepIndex];
            circle.classList.remove('bg-blue-600');
            circle.classList.add('bg-green-600');
        }

        function markCompletedSteps() {
            document.querySelectorAll('.form-step').forEach((step, index) => {
                if (index < currentStep && isStepValid(index)) {
                    markStepCompleted(index);
                }
            });
        }

        function isStepValid(stepIndex) {
            const stepElement = document.querySelectorAll('.form-step')[stepIndex];
            const requiredFields = stepElement.querySelectorAll('[required]');
            const urlFields = stepElement.querySelectorAll('input[type="url"]');

            for (let field of requiredFields) {
                if (!field.value || field.value === '') {
                    return false;
                }
            }

            for (let field of urlFields) {
                if (field.value && !isValidUrl(field.value)) {
                    return false;
                }
            }

            return true;
        }

        function validateStep() {
            const currentStepElement = document.querySelectorAll('.form-step')[currentStep];
            const requiredFields = currentStepElement.querySelectorAll('[required]');
            const urlFields = currentStepElement.querySelectorAll('input[type="url"]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value || field.value === '') {
                    field.classList.add('is-invalid');
                    field.classList.remove('is-valid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });

            urlFields.forEach(field => {
                if (field.value && !isValidUrl(field.value)) {
                    field.classList.add('is-invalid');
                    field.classList.remove('is-valid');
                    isValid = false;

                    // Update pesan error
                    let feedback = field.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = 'Masukkan URL yang valid (contoh: https://example.com)';
                    }
                } else if (field.value) {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });

            return isValid;
        }

        function validateAllSteps() {
            let isValid = true;
            const allRequiredFields = document.querySelectorAll('[required]');
            const allUrlFields = document.querySelectorAll('input[type="url"]');

            allRequiredFields.forEach(field => {
                if (!field.value || field.value === '') {
                    isValid = false;
                    field.classList.add('is-invalid');
                }
            });

            allUrlFields.forEach(field => {
                if (field.value && !isValidUrl(field.value)) {
                    isValid = false;
                    field.classList.add('is-invalid');

                    let feedback = field.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = 'Masukkan URL yang valid (contoh: https://example.com)';
                    }
                }
            });

            return isValid;
        }

        function collectFormData() {
            const formData = new FormData(document.getElementById('multiStepForm'));
            const answers = [];
            const seen = new Set();

            for (let [key, value] of formData.entries()) {
                if (key.startsWith('answers[')) {
                    const matches = key.match(/\[(\d+)\]\[([^\]]+)\]/);
                    if (matches) {
                        const [, questionId, field] = matches;
                        if (!seen.has(questionId)) {
                            seen.add(questionId);

                            const scoreValue = formData.get(`answers[${questionId}][score_independent]`);
                            const answerTextValue = formData.get(`answers[${questionId}][answer_text]`);
                            const urlLinkValue = formData.get(`answers[${questionId}][url_link]`);

                            if (scoreValue) {
                                answers.push({
                                    question_id: parseInt(questionId),
                                    score_independent: parseInt(scoreValue),
                                    answer_text: answerTextValue || null,
                                    url_link: urlLinkValue || null
                                });
                            }
                        }
                    }
                }
            }
            return {
                answers
            };
        }

        async function saveDraft() {
            const rawData = collectFormData();
            const data = cleanFormData(rawData);

            if (data.answers.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan jawab minimal satu pertanyaan sebelum menyimpan draft.',
                    confirmButtonColor: '#3b82f6',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }

            const result = await Swal.fire({
                title: 'Simpan Draft?',
                text: "Anda dapat melanjutkan pengisian formulir nanti.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Simpan Draft!',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: true,
                preConfirm: async () => {
                    try {
                        const saveDraftBtn = document.getElementById('saveDraftBtn');
                        const originalText = saveDraftBtn.textContent;
                        saveDraftBtn.disabled = true;
                        saveDraftBtn.textContent = 'Menyimpan...';

                        const response = await fetch('/answers/save-draft', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': getCsrfToken(),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(data)
                        });

                        if (!response.ok) {
                            const errorData = await processResponse(response);
                            throw new Error(errorData.message ||
                                `Error ${response.status}: ${response.statusText}`);
                        }

                        const resultData = await processResponse(response);
                        return resultData;
                    } catch (error) {
                        Swal.showValidationMessage(`Request failed: ${error.message}`);
                    } finally {
                        const saveDraftBtn = document.getElementById('saveDraftBtn');
                        saveDraftBtn.disabled = false;
                        saveDraftBtn.textContent = '💾 Simpan Draft';
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            });

            if (result.isConfirmed && result.value) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Draft berhasil disimpan',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'OK'
                });
            }
        }

        async function submitForm() {
            const rawData = collectFormData();
            const data = cleanFormData(rawData);
            const totalQuestions = document.querySelectorAll('.question-container').length;

            if (data.answers.length < totalQuestions) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan jawab semua pertanyaan sebelum mengirim.',
                    confirmButtonColor: '#3b82f6',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }

            const result = await Swal.fire({
                title: 'Kirim Formulir?',
                text: "Anda tidak akan bisa mengedit jawaban setelah pengiriman!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kirim Sekarang!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: async () => {
                    try {
                        const submitBtn = document.getElementById('submitBtn');
                        const originalText = submitBtn.textContent;
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Mengirim...';

                        const response = await fetch('/answers/submit', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': getCsrfToken(),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(data)
                        });

                        if (!response.ok) {
                            const errorData = await processResponse(response);

                            // Jika ada error validasi, tampilkan detailnya
                            if (errorData.errors) {
                                const errorMessage = displayValidationErrors(errorData.errors);
                                throw new Error(errorMessage);
                            }

                            throw new Error(errorData.message ||
                                `Error ${response.status}: ${response.statusText}`);
                        }

                        const resultData = await processResponse(response);
                        return resultData;
                    } catch (error) {
                        let errorMessage = error.message;

                        // Jika error message mengandung HTML, gunakan html property
                        if (error.message.includes('<ul>')) {
                            Swal.showValidationMessage({
                                html: error.message
                            });
                        } else {
                            Swal.showValidationMessage(`Request failed: ${error.message}`);
                        }
                        throw error;
                    } finally {
                        const submitBtn = document.getElementById('submitBtn');
                        submitBtn.disabled = false;
                        submitBtn.textContent = '✓ Kirim';
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            });

            if (result.isConfirmed && result.value) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Formulir berhasil dikirim',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'OK'
                });
                window.location.reload();
            }
        }
    </script>
@endpush
