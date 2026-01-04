/**
 * Evaris Form AJAX Handler
 */

(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.evaris-form[data-ajax="true"]');
        
        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const wrapper = form.closest('.evaris-form-wrapper');
                const submitBtn = form.querySelector('.evaris-form__submit');
                
                // Add loading state
                form.classList.add('evaris-form--loading');
                submitBtn.disabled = true;
                
                // Get form data
                const formData = new FormData(form);
                
                // Send AJAX request
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(response) {
                    return response.text();
                })
                .then(function(html) {
                    // Parse response and update form
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newWrapper = doc.querySelector('#' + wrapper.id);
                    
                    if (newWrapper) {
                        wrapper.innerHTML = newWrapper.innerHTML;
                        
                        // Re-init AJAX for new form if exists
                        const newForm = wrapper.querySelector('.evaris-form[data-ajax="true"]');
                        if (newForm) {
                            initForm(newForm);
                        }
                    }
                })
                .catch(function(error) {
                    console.error('Form error:', error);
                    form.classList.remove('evaris-form--loading');
                    submitBtn.disabled = false;
                    
                    // Show error
                    let errorDiv = wrapper.querySelector('.evaris-form-error');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'evaris-form-error';
                        form.insertBefore(errorDiv, form.firstChild);
                    }
                    errorDiv.textContent = 'Произошла ошибка. Попробуйте позже.';
                });
            });
        });
        
        function initForm(form) {
            form.addEventListener('submit', arguments.callee);
        }
    });
})();
