/* ====================================
   FORMS COMPONENT
   ==================================== */

:root {
    --form-input-border: #ddd;
    --form-input-focus: #3498db;
    --form-input-error: #e74c3c;
    --form-input-success: #27ae60;
    --form-label-color: #333;
    --form-help-color: #666;
}

/* Form Group */
.form-group {
    margin-bottom: 1.5rem;
    position: relative;
}

/* Form Labels */
.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--form-label-color);
    font-size: 0.95rem;
}

.form-label .required {
    color: var(--form-input-error);
    margin-left: 0.25rem;
}

/* Form Inputs */
.form-input,
.form-textarea,
.form-select {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--form-input-border);
    border-radius: 5px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
    background-color: #ffffff;
}

.form-input:focus,
.form-textarea:focus,
.form-select:focus {
    outline: none;
    border-color: var(--form-input-focus);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-input:disabled,
.form-textarea:disabled,
.form-select:disabled {
    background-color: #f5f5f5;
    cursor: not-allowed;
}

/* Textarea */
.form-textarea {
    min-height: 120px;
    resize: vertical;
}

/* Select */
.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1em;
    padding-right: 2.5rem;
}

/* Checkbox & Radio */
.form-checkbox,
.form-radio {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    margin-bottom: 0.5rem;
}

.form-checkbox input[type="checkbox"],
.form-radio input[type="radio"] {
    width: auto;
    margin: 0;
    cursor: pointer;
}

.form-checkbox label,
.form-radio label {
    cursor: pointer;
    color: var(--form-label-color);
}

/* Input with Icon */
.form-input-icon {
    position: relative;
}

.form-input-icon i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.form-input-icon .form-input {
    padding-left: 2.5rem;
}

/* Input Validation States */
.form-group.success .form-input,
.form-group.success .form-textarea,
.form-group.success .form-select {
    border-color: var(--form-input-success);
}

.form-group.error .form-input,
.form-group.error .form-textarea,
.form-group.error .form-select {
    border-color: var(--form-input-error);
}

/* Validation Messages */
.validation-message {
    font-size: 0.85rem;
    margin-top: 0.25rem;
    display: block;
}

.validation-message.success {
    color: var(--form-input-success);
}

.validation-message.error {
    color: var(--form-input-error);
}

/* Help Text */
.form-help {
    font-size: 0.85rem;
    color: var(--form-help-color);
    margin-top: 0.25rem;
}

/* Input Groups */
.input-group {
    display: flex;
    align-items: center;
}

.input-group .form-input {
    flex: 1;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group .input-group-addon {
    padding: 0.75rem 1rem;
    background-color: #f5f5f5;
    border: 1px solid var(--form-input-border);
    border-left: none;
    border-top-right-radius: 5px;
    border-bottom-right-radius: 5px;
    color: #666;
}

/* File Input */
.form-file {
    position: relative;
}

.form-file-input {
    position: absolute;
    left: -9999px;
    opacity: 0;
}

.form-file-label {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    background-color: #f5f5f5;
    border: 1px solid var(--form-input-border);
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-file-label:hover {
    background-color: #e8e8e8;
}

.form-file-text {
    margin-left: 0.5rem;
    color: #666;
}

/* Range Input */
.form-range {
    width: 100%;
    height: 6px;
    background: #f5f5f5;
    border-radius: 3px;
    outline: none;
}

.form-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    background: var(--form-input-focus);
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-range::-webkit-slider-thumb:hover {
    transform: scale(1.2);
}

/* Search Form */
.search-form {
    position: relative;
}

.search-input {
    width: 100%;
    padding: 0.875rem 3rem 0.875rem 1.5rem;
    border: 2px solid transparent;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.search-input:focus {
    border-color: var(--form-input-focus);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.search-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: var(--form-input-focus);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-btn:hover {
    background-color: #2980b9;
    transform: translateY(-50%) scale(1.05);
}

/* Newsletter Form */
.newsletter-form .form-group {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.newsletter-input {
    flex: 1;
    padding: 1rem 1.5rem;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.newsletter-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
}

.newsletter-btn {
    padding: 1rem 2rem;
    background-color: #2c3e50;
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.newsletter-btn:hover {
    background-color: #34495e;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .newsletter-form .form-group {
        flex-direction: column;
    }
    
    .newsletter-btn {
        width: 100%;
    }
    
    .input-group {
        flex-direction: column;
    }
    
    .input-group .form-input {
        border-radius: 5px;
    }
    
    .input-group .input-group-addon {
        border-left: 1px solid var(--form-input-border);
        border-top: none;
        border-radius: 0 0 5px 5px;
        width: 100%;
        text-align: center;
    }
}