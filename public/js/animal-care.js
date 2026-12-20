document.addEventListener('DOMContentLoaded', () => {

    const steps = document.querySelectorAll('.form-step');
    const nextBtns = document.querySelectorAll('.next-step');
    const prevBtns = document.querySelectorAll('.prev-step');
    const stepItems = document.querySelectorAll('.step-item');

    let currentStep = 0;

    function showStep(index) {
        steps.forEach((step, i) => {
            step.classList.toggle('active', i === index);
        });

        stepItems.forEach((item, i) => {
            item.classList.toggle('active', i <= index);
        });
    }

    const form = document.querySelector('#multiStepForm');

    form.addEventListener('submit', function (e) {

        const currentStepEl = steps[currentStep];

        if (!validateStep(currentStepEl)) {
            e.preventDefault();
            return false;
        }

    });

    // Validate only current step
    function validateStep(step) {
        let isValid = true;
        let firstInvalid = null;

        const inputs = step.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {

            // skip hidden fields (important for "other" inputs)
            if (input.offsetParent === null) return;

            // custom required check
            if (input.hasAttribute('data-required') || input.dataset.required === "true") {
                if (!input.value || input.value.trim() === '') {
                    isValid = false;

                    if (!firstInvalid) firstInvalid = input;

                    showError(input, 'This field is required');
                } else {
                    clearError(input);
                }
            }

            // radio group validation
            if (input.type === 'radio') {
                const name = input.name;
                const checked = step.querySelector(`input[name="${name}"]:checked`);
                if (!checked) {
                    isValid = false;
                }
            }

        });
        // Female reproductive status validation
        const gender = step.querySelector('#gender');

        if (gender && gender.value == '0') {

            const checked = step.querySelectorAll(
                '#female_reproductive_status input[type="checkbox"]:checked'
            );

            if (checked.length === 0) {
                isValid = false;

                const firstCheckbox = step.querySelector(
                    '#female_reproductive_status input[type="checkbox"]'
                );

                if (!firstInvalid) {
                    firstInvalid = firstCheckbox;
                }

                showError(firstCheckbox, 'Please select at least one reproductive status');
            } else {
                clearError(
                    step.querySelector('#female_reproductive_status input[type="checkbox"]')
                );
            }
        }

        // Procedures validation - at least one must be checked
        const proceduresContainer = step.querySelector('#procedures');

        if (proceduresContainer) {

            const checkedProcedures = proceduresContainer.querySelectorAll(
                'tbody input[type="checkbox"]:checked'
            );

            const firstProcedureCheckbox = proceduresContainer.querySelector(
                'tbody input[type="checkbox"]'
            );

            if (checkedProcedures.length === 0) {
                isValid = false;

                if (!firstInvalid) {
                    firstInvalid = firstProcedureCheckbox;
                }

                showError(firstProcedureCheckbox, 'Please select at least one procedure');
            } else {
                clearError(firstProcedureCheckbox);
            }
        }

        if (firstInvalid) {
            firstInvalid.focus();
        }

        return isValid;
    }

    function showError(input, message) {
        let error = input.parentElement.querySelector('.js-error');

        if (!error) {
            error = document.createElement('div');
            error.className = 'text-danger js-error';
            input.parentElement.appendChild(error);
        }

        error.innerText = message;
    }

    function clearError(input) {
        let error = input.parentElement.querySelector('.js-error');
        if (error) error.remove();
    }

    nextBtns.forEach(btn => {
        btn.addEventListener('click', () => {

            const currentStepEl = steps[currentStep];

            if (!validateStep(currentStepEl)) return;

            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
            }
        });
    });

    prevBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        });
    });

    showStep(currentStep);

});




////////

//get Departments
$('#faculty').on('change', function() {
    var faculty = $(this).val();
    var rawDepartmentsUrl = $(this).data('departments-url') || '/get-departments';
    var departmentsUrl = rawDepartmentsUrl;
    try {
        departmentsUrl = new URL(rawDepartmentsUrl, window.location.origin).pathname.replace(/\/+$/, '');
    } catch (e) {
        departmentsUrl = String(rawDepartmentsUrl).replace(/\/+$/, '');
    }

    if (!faculty) {
        $('#department').html('<option value="">Choose Department</option>');
        return;
    }

    $.ajax({
            url: departmentsUrl + '/' + faculty,
            method: 'GET',
            success: function (response) {

                let options = '<option value="">Choose Department</option>';

                $.each(response, function (index, department) {
                    options += `<option value="${department.id}">${department.name_english}</option>`;
                });

                $('#department').html(options);
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
    });

});
///////

//add supervisor 

let supervisorIndex = $('.supervisor-item').length;

$('#add-supervisor').click(function () {

    let newSupervisor = `
        <div class="row supervisor-item align-items-end mt-2">

            <div class="form-group col-md-4 mb-3">
                <label>Name *</label>
                <input type="text"
                       class="form-control"
                       name="supervisors[${supervisorIndex}][name]"
                       data-required="true">
            </div>

            <div class="form-group col-md-4 mb-3">
                <label>Affiliation *</label>
                <input type="text"
                       class="form-control"
                       name="supervisors[${supervisorIndex}][affiliation]"
                       data-required="true">
            </div>

            <div class="form-group col-md-3 mb-3">
                <label>Email *</label>
                <input type="email"
                       class="form-control"
                       name="supervisors[${supervisorIndex}][email]"
                       data-required="true">
            </div>

            <div class="form-group col-md-1 mb-3">
                <button type="button" class="btn btn-danger remove-supervisor">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>
    `;

    $('#supervisors-container').append(newSupervisor);

    supervisorIndex++;
});

$(document).on('click', '.remove-supervisor', function () {
    $(this).closest('.supervisor-item').remove();
});
///end add supervisors


//display female reproductive
$('#gender').on('change', function() {
    var gender = $(this).val();

    if (gender == 0) {
        $('#female_reproductive_status').removeClass('d-none');
    } else {
        $('#female_reproductive_status').addClass('d-none');
    }
});
///////

//is rare 
$('input[name="is_rare"]').on('change', function () {

    if ($(this).val() == '1') {
        $('#rare_details').removeClass('d-none');
        $('#rare_details_input').attr('data-required', 'true');
    } else {
        $('#rare_details').addClass('d-none');
        $('#rare_details_input')
            .removeAttr('data-required')
            .val('');
    }

});
//


//is license required 
$('input[name="is_license_required"]').on('change', function () {

    if ($(this).val() == '1') {
        $('#license_attachment').removeClass('d-none');
        $('#license_attachment_input').attr('data-required', 'true');
    } else {
        $('#license_attachment').addClass('d-none');
        $('#license_attachment_input')
            .removeAttr('data-required')
            .val('');
    }

});
//


//preform euthanasia
$('input[name="perform_euthanasia"]').on('change', function () {

    if ($(this).val() == '1') {
        $('#euthanasia_procedures').removeClass('d-none');
        $('#euthanasia_method').attr('data-required', 'true');
    } else {
        $('#euthanasia_procedures').addClass('d-none');
        $('#chemical_procedures').addClass('d-none');
        $('#physical_procedures').addClass('d-none');
        $('#other_chemical_method').addClass('d-none');
        $('#euthanasia_method')
            .removeAttr('data-required')
            .val('');
        $('input[name="drug"], input[name="dose"], input[name="route"], input[name="other_chemical_method"], textarea[name="physical_method_description"]')
            .removeAttr('data-required')
            .val('');
    }

});
//


//euthanasia_procedures
$('#euthanasia_method').on('change', function() {
    var euthanasia_method = $(this).val();

    if (euthanasia_method == "chemical_method") {
        $('#chemical_procedures').removeClass('d-none');
        $('#physical_procedures').addClass('d-none');
        $('input[name="drug"], input[name="dose"], input[name="route"]').attr('data-required', 'true');
        $('textarea[name="physical_method_description"]').removeAttr('data-required').val('');
    } else if (euthanasia_method == "physical_method") {
        $('#chemical_procedures').addClass('d-none');
        $('#other_chemical_method').addClass('d-none');
        $('#physical_procedures').removeClass('d-none');
        $('textarea[name="physical_method_description"]').attr('data-required', 'true');
        $('input[name="drug"], input[name="dose"], input[name="route"], input[name="other_chemical_method"]')
            .removeAttr('data-required')
            .val('');
    } else {
        $('#chemical_procedures').addClass('d-none');
        $('#other_chemical_method').addClass('d-none');
        $('#physical_procedures').addClass('d-none');
        $('input[name="drug"], input[name="dose"], input[name="route"], input[name="other_chemical_method"], textarea[name="physical_method_description"]')
            .removeAttr('data-required')
            .val('');
    }
});
///////

//chemical methods
$('#chemical_method').on('change', function() {
    var chemical_method = $(this).val();
    if (chemical_method == 'other_method') {
        $('#other_chemical_method').removeClass('d-none');
        $('input[name="other_chemical_method"]').attr('data-required', 'true');
    } else {
        $('#other_chemical_method').addClass('d-none');
        $('input[name="other_chemical_method"]').removeAttr('data-required').val('');
    }
});
///////


//temprature
$('#temprature').on('change', function() {
    var temprature = $(this).val();
    if(temprature == 'other') {
        $('#other_temprature').removeClass('d-none');
        $('textarea[name="other_temprature"]').attr('data-required', 'true');
    }else{
        $('#other_temprature').addClass('d-none');
        $('textarea[name="other_temprature"]')
            .removeAttr('data-required')
            .val('');
    }
});
///////


//humidity
$('#humidity').on('change', function() {
    var humidity = $(this).val();
    if(humidity == 'other') {
        $('#other_humidity').removeClass('d-none');
        $('textarea[name="other_humidity"]').attr('data-required', 'true');
    }else{
        $('#other_humidity').addClass('d-none');
        $('textarea[name="other_humidity"]')
            .removeAttr('data-required')
            .val('');
    }
});
///////


//other_method_of_disposal
$('input[name="method_of_disposal"]').on('change', function() {
    var method_of_disposal = $(this).val();
    if(method_of_disposal == 'other') {
        $('#other_method_of_disposal').removeClass('d-none');
        $('textarea[name="other_method_of_disposal"]').attr('data-required', 'true');
    }else{
        $('#other_method_of_disposal').addClass('d-none');
        $('textarea[name="other_method_of_disposal"]')
            .removeAttr('data-required')
            .val('');
    }
});
///////




//is hazardous_chemicals_used  
$('input[name="hazardous_chemicals_used"]').on('change', function () {

    if ($(this).val() == '1') {

        $('#chemical-container').removeClass('d-none');

        $('#chemical-container')
            .find('[data-required-temp]')
            .attr('data-required', 'true')
            .removeAttr('data-required-temp');

    } else {

        $('#chemical-container').addClass('d-none');

        $('#chemical-container')
            .find('[data-required]')
            .attr('data-required-temp', 'true')
            .removeAttr('data-required')
            .val('');

        $('#chemical-container textarea').val('');
    }

});
//

//chemicals
let chemicalIndex = $('.chemical-item').length;

$('#add-chemical').click(function () {

    let newChemical = `
        <div class="row chemical-item align-items-end mt-2">

            <div class="form-group col-md-3 mb-3">
                <label>Name *</label>
                <input type="text"
                       class="form-control"
                       name="hazardous_chemicals[${chemicalIndex}][chemical_name]"
                       data-required="true">
            </div>

            <div class="form-group col-md-3 mb-3">
                <label>Risk *</label>
                <input type="text"
                       class="form-control"
                       name="hazardous_chemicals[${chemicalIndex}][chemical_risk]"
                       data-required="true">
            </div>

            <div class="form-group col-md-5 mb-3">
                <label>How to deal *</label>
                <textarea class="form-control"
                          name="hazardous_chemicals[${chemicalIndex}][how_to_deal]"
                          data-required="true"></textarea>
            </div>

            <div class="form-group col-md-1 mb-3">
                <button type="button" class="btn btn-danger remove-chemical">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>
    `;

    $('#chemical-container').append(newChemical);

    chemicalIndex++;
});

$(document).on('click', '.remove-chemical', function () {
    $(this).closest('.chemical-item').remove();
});

//end chemicals





//research_involve_fieldwork
$('input[name="research_involve_fieldwork"]').on('change', function () {

    if ($(this).val() == '1') {
        $('#where_fieldwork').removeClass('d-none');
        $('input[name="where_fieldwork"]').attr('data-required', 'true');
    } else {
        $('#where_fieldwork').addClass('d-none');
        $('input[name="where_fieldwork"]')
            .removeAttr('data-required')
            .val('');
    }

});
//


//received_required_permission_fieldwork
$('input[name="received_required_permission_fieldwork"]').on('change', function () {

    if ($(this).val() == '1') {
        $('#fieldwork_permission_attach').removeClass('d-none');
        $('input[name="fieldwork_permission_attach"]').attr('data-required', 'true');
    } else {
        $('#fieldwork_permission_attach').addClass('d-none');
        $('input[name="fieldwork_permission_attach"]')
            .removeAttr('data-required')
            .val('');
    }

});
//

// Dynamic attachment labels, visibility, and required state based on project_type (thesis / research)
function syncAttachmentsByProjectType() {
    var projectType = $('select[name="project_type"]').val() === 'research' ? 'research' : 'thesis';
    var $notice = $('#iacuc-attachments-type-notice');

    if ($notice.length) {
        var heading = $notice.attr('data-' + projectType + '-title');
        if (heading) {
            $notice.text(heading);
        }
    }

    $('[data-attachment-card]').each(function () {
        var $card = $(this);
        var isVisible = $card.attr('data-' + projectType + '-visible') === '1';
        var isRequired = isVisible && $card.attr('data-' + projectType + '-required') === '1';
        var labelTitle = $card.attr('data-' + projectType + '-title') || '';
        var labelDescription = $card.attr('data-' + projectType + '-description') || $card.attr('data-' + projectType + '-label') || '';
        var fileHint = $card.attr('data-file-hint') || '';
        var $input = $card.find('input[type="file"]');

        $card.toggleClass('d-none', !isVisible);
        $card.find('.iacuc-attachment-label-title').text(labelTitle ? labelTitle + ':' : '');
        $card.find('.iacuc-attachment-label-text').text(labelDescription);
        $card.find('.iacuc-attachment-required-mark').text(isRequired ? ' *' : '');
        $card.find('.iacuc-attachment-hint').text((isRequired ? 'Required' : 'Optional') + ' — ' + fileHint);

        if (isRequired) {
            $input.attr('data-required', 'true');
        } else {
            $input.removeAttr('data-required');
            $card.find('.js-error').remove();
        }

        if (!isVisible) {
            $input.val('');
            $card.find('.iacuc-file-list').empty();
            $card.find('.js-error').remove();
        }
    });
}

$('select[name="project_type"]').on('change', syncAttachmentsByProjectType);
$(syncAttachmentsByProjectType);