@extends('dashboard.master') <!-- استبدليها بامتداد التخطيط الخاص بك -->




@section('content')
<main class="page-content" dir="rtl">
    <div class="row">
        <div class="col-12 d-flex">
            <div class="card radius-10 w-100" style="background-color: #1b2234; color: #fff;">
                
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">إنشاء اختبار جديد</h5>
                </div>

                <div class="card-body">
                    <form action="#" method="POST" id="quiz-form">
                        @csrf

                        <!-- معلومات الاختبار الأساسية -->
                        <div class="mb-3">
                            <label class="form-label">عنوان الاختبار</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" name="title" required placeholder="أدخل عنوان الاختبار...">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label">مدة الاختبار (دقائق)</label>
                                <input type="number" class="form-control bg-dark text-white border-secondary" name="duration" required placeholder="مثال: 60">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label">تاريخ البدء</label>
                                <input type="datetime-local" class="form-control bg-dark text-white border-secondary" name="start_time" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">تاريخ الانتهاء</label>
                                <input type="datetime-local" class="form-control bg-dark text-white border-secondary" name="end_time" required>
                            </div>
                        </div>

                        <hr class="border-secondary">

                        <!-- حاوية الأسئلة (ستبدأ فارغة تماماً) -->
                        <h5 class="mb-3 text-info">أسئلة الاختبار</h5>
                        <div id="questions-container"></div>

                        <!-- زر إضافة سؤال (هو أول ما يظهر للمستخدم) -->
                        <button type="button" id="add-question-btn" class="btn btn-outline-primary col-12 mt-2 mb-3 py-2">
                            <i class="fas fa-plus me-1"></i> إضافة سؤال جديد
                        </button>

                        <hr class="border-secondary">

                        <button type="submit" class="btn btn-success col-12 py-2">
                            <i class="fas fa-save me-1"></i> حفظ الاختبار
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</main>

<script>
    let questionIndex = 0;

    // تم حذف الكود الذي كان يضيف سؤالاً تلقائياً عند تحميل الصفحة لتبقى فارغة تماماً

    document.getElementById('add-question-btn').addEventListener('click', function () {
        let questionItems = document.querySelectorAll('.question-item');
        
        // إذا كان هناك سؤال سابق، نتحقق من تعبئته قبل السماح بإضافة سؤال جديد
        if (questionItems.length > 0) {
            let lastQuestion = questionItems[questionItems.length - 1];
            let titleInput = lastQuestion.querySelector('.question-title-input');
            let optionInputs = lastQuestion.querySelectorAll('.option-input');
            let correctAnswerInput = lastQuestion.querySelector('.correct-answer-input');

            // التأكد من أن نص السؤال غير فارغ
            if (!titleInput.value.trim()) {
                alert('الرجاء إدخال نص السؤال الحالي قبل الانتقال للسؤال التالي!');
                titleInput.focus();
                return;
            }

            // التأكد من أن الخيارات (لو كان اختيار من متعدد) غير فارغة
            let isValidOptions = true;
            optionInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValidOptions = false;
                }
            });

            if (!isValidOptions) {
                alert('الرجاء تعبئة جميع خيارات السؤال الحالي أولاً!');
                return;
            }

            // التأكد من إدخال الإجابة الصحيحة
            if (correctAnswerInput && !correctAnswerInput.value.trim()) {
                alert('الرجاء تحديد الإجابة الصحيحة للسؤال الحالي!');
                correctAnswerInput.focus();
                return;
            }
        }

        // إضافة السؤال الجديد
        addNewQuestion();
    });

    function addNewQuestion() {
        let container = document.getElementById('questions-container');
        
        let questionHTML = `
            <div class="card bg-dark text-white border-secondary mb-3 p-3 question-item" data-index="${questionIndex}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="m-0 text-warning">السؤال رقم ${questionIndex + 1}</h6>
                    <button type="button" class="btn btn-sm btn-danger remove-question-btn">حذف السؤال</button>
                </div>

                <div class="mb-3">
                    <label class="form-label">نص السؤال</label>
                    <input type="text" name="questions[${questionIndex}][title]" class="form-control bg-dark text-white border-secondary question-title-input" required placeholder="اكتب السؤال هنا...">
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع السؤال</label>
                    <select name="questions[${questionIndex}][type]" class="form-select bg-dark text-white border-secondary question-type-select" data-index="${questionIndex}">
                        <option value="multiple">اختيار من متعدد (4 خيارات)</option>
                        <option value="true_false">صح وخطأ</option>
                    </select>
                </div>

                <div class="options-wrapper-${questionIndex}">
                    <label class="form-label">الخيارات والإجابة الصحيحة</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">1</span>
                        <input type="text" name="questions[${questionIndex}][options][0]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الأول" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">2</span>
                        <input type="text" name="questions[${questionIndex}][options][1]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الثاني" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">3</span>
                        <input type="text" name="questions[${questionIndex}][options][2]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الثالث" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">4</span>
                        <input type="text" name="questions[${questionIndex}][options][3]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الرابع" required>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label text-success">رقم الخيار الصحيح (1 أو 2 أو 3 أو 4):</label>
                        <input type="number" min="1" max="4" name="questions[${questionIndex}][correct_answer]" class="form-control bg-dark text-white border-secondary correct-answer-input" required placeholder="مثال: 2">
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', questionHTML);
        questionIndex++;
    }

    // زر الحذف
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-question-btn')) {
            e.target.closest('.question-item').remove();
        }
    });

    // تغيير نوع السؤال (اختياري أو صح/خطأ)
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('question-type-select')) {
            let index = e.target.getAttribute('data-index');
            let wrapper = document.querySelector(`.options-wrapper-${index}`);
            let type = e.target.value;

            if (type === 'true_false') {
                wrapper.innerHTML = `
                    <label class="form-label">حدد الإجابة الصحيحة:</label>
                    <select name="questions[${index}][correct_answer]" class="form-select bg-dark text-white border-secondary correct-answer-input" required>
                        <option value="true">صح</option>
                        <option value="false">خطأ</option>
                    </select>
                `;
            } else {
                wrapper.innerHTML = `
                    <label class="form-label">الخيارات والإجابة الصحيحة</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">1</span>
                        <input type="text" name="questions[${index}][options][0]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الأول" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">2</span>
                        <input type="text" name="questions[${index}][options][1]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الثاني" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">3</span>
                        <input type="text" name="questions[${index}][options][2]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الثالث" required>
                    </div>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-secondary text-white border-secondary">4</span>
                        <input type="text" name="questions[${index}][options][3]" class="form-control bg-dark text-white border-secondary option-input" placeholder="الخيار الرابع" required>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label text-success">رقم الخيار الصحيح (1 أو 2 أو 3 أو 4):</label>
                        <input type="number" min="1" max="4" name="questions[${index}][correct_answer]" class="form-control bg-dark text-white border-secondary correct-answer-input" required placeholder="مثال: 2">
                    </div>
                `;
            }
        }
    });
</script>
@endsection