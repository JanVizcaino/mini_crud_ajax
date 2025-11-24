document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("colab_form");
    if (!form) return;

    const fields = form.querySelectorAll('input:not([type="submit"]), textarea, select');

    fields.forEach(field => {
        field.addEventListener('input', () => validateField(field));
        field.addEventListener('blur', () => validateField(field));
    });
});

function validateField(field) {
    const fieldWrapper = field.closest('[data-field-name]');
    if (!fieldWrapper) return true;

    clearError(fieldWrapper);

    let isValid = true;
    let errorMsg = '';

    if (field.required && !field.value.trim()) {
        isValid = false;
        errorMsg = 'Este campo es obligatorio';
    }

    if (isValid && field.type === 'email' && field.value.trim()) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(field.value)) {
            isValid = false;
            errorMsg = 'Email no válido';
        }
    }

    if (isValid && field.minLength && field.value.length > 0 && field.value.length < field.minLength) {
        isValid = false;
        errorMsg = `Mínimo ${field.minLength} caracteres`;
    }

    if (isValid && field.maxLength && field.maxLength > 0 && field.value.length > field.maxLength) {
        isValid = false;
        errorMsg = `Máximo ${field.maxLength} caracteres`;
    }

    if (isValid && field.type === 'number' && field.value) {
        const value = parseFloat(field.value);
        if (isNaN(value)) {
            isValid = false;
            errorMsg = 'Debe ser un número';
        } else if (field.min !== '' && value < parseFloat(field.min)) {
            isValid = false;
            errorMsg = `Mínimo ${field.min}`;
        } else if (field.max !== '' && value > parseFloat(field.max)) {
            isValid = false;
            errorMsg = `Máximo ${field.max}`;
        }
    }

    if (!isValid) {
        showError(fieldWrapper, errorMsg, field);
    }

    return isValid;
}

function showError(fieldWrapper, message, fieldElement) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'text-red-600 text-sm mt-1 error-message';
    errorDiv.textContent = message;
    fieldWrapper.appendChild(errorDiv);

    const field = fieldElement || fieldWrapper.querySelector('input, textarea, select');
    if (field) {
        field.classList.add('border-red-500');
        field.classList.remove('border-gray-300');
    }
}

function clearError(fieldWrapper) {
    const errorMsg = fieldWrapper.querySelector('.error-message');
    if (errorMsg) errorMsg.remove();

    const field = fieldWrapper.querySelector('input, textarea, select');
    if (field) {
        field.classList.remove('border-red-500');
        field.classList.add('border-gray-300');
    }
}