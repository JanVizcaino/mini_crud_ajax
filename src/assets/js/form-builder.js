document.addEventListener("DOMContentLoaded", async function () {
    const questions = await getQuestions(); 
    await renderFieldsets(questions);
    
    if (window.OLD_FIELD && Object.keys(window.OLD_FIELD).length > 0) {
        hydrateForm(window.OLD_FIELD);
    }
    if (window.ERRORES && Object.keys(window.ERRORES).length > 0) {
        showErrors(window.ERRORES);
    }

    if (typeof setupValidation === "function") {
        setupValidation();
    }
});

async function getQuestions(){
    try {
        const resp = await fetch('./data/form.json');

        if (!resp.ok) {
            console.error('Failed to fetch questions.json:', resp.status, resp.statusText);
            return [];
        }

        const json = await resp.json();
        return json;
    } catch (err) {
        console.error('Error fetching questions.json:', err);
        return [];
    }
}

async function renderFieldsets(questions) {
    const container = document.getElementById("colab_form");
    container.innerHTML = ""; // Limpia antes de renderizar

    questions.forEach(fieldset => {
        const fieldSetDiv = document.createElement("fieldset");
        fieldSetDiv.className = "p-4 rounded-md space-y-4 shadow-lg";

        const legend = document.createElement("legend");
        legend.textContent = fieldset.seccion;
        legend.className = "font-semibold text-lg";
        fieldSetDiv.appendChild(legend);

        fieldset.campos.forEach(campo => {
            const fieldWrapper = document.createElement("div");
            fieldWrapper.className = "mb-4";
            fieldWrapper.dataset.fieldName = campo.name;

            const label = document.createElement("label");
            label.textContent = campo.label;
            label.className = "block mb-1 font-medium";
            label.htmlFor = campo.id;

            if (campo.required) {
                const asterisk = document.createElement("span");
                asterisk.textContent = " *";
                asterisk.className = "text-red-500";
                label.appendChild(asterisk);
            }

            let field;

            // Crear elemento según tipo
            if (campo.tipo === "textarea") {
                field = document.createElement("textarea");
                if (campo.rows) field.rows = campo.rows;
            } 
            else if (campo.tipo === "select") {
                field = document.createElement("select");
                campo.opciones?.forEach(opt => {
                    const option = document.createElement("option");
                    option.value = opt;
                    option.textContent = opt;
                    if (campo.value && campo.value === opt) option.selected = true;
                    field.appendChild(option);
                });
            } 
            else if (campo.tipo === "radio" || campo.tipo === "checkbox") {
                field = document.createElement("div");
                field.className = "flex flex-wrap gap-4";

                campo.opciones?.forEach(opt => {
                    const wrapper = document.createElement("span");
                    wrapper.className = "flex items-center gap-2";

                    const input = document.createElement("input");
                    input.type = campo.tipo;
                    input.name = campo.tipo === "checkbox" ? `${campo.name}[]` : campo.name;
                    input.id = `${campo.id}_${opt}`;
                    input.value = opt;
                    if (campo.required) input.required = true;

                    const lbl = document.createElement("label");
                    lbl.setAttribute("for", `${campo.id}_${opt}`);
                    lbl.textContent = opt;
                    lbl.className = "cursor-pointer";

                    wrapper.appendChild(input);
                    wrapper.appendChild(lbl);
                    field.appendChild(wrapper);
                });
            } 
            else {
                field = document.createElement("input");
                field.type = campo.tipo;
            }

            // ✅ Asignar atributos comunes (solo si el campo no es radio/checkbox group)
            if (campo.tipo !== "radio" && campo.tipo !== "checkbox") {
                field.name = campo.name;
                field.id = campo.id;
                field.className = "border border-gray-300 rounded-md p-4 min-h-12 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent";

                const attrs = ["required", "placeholder", "min", "max", "step", "minlength", "maxlength", "value"];
                attrs.forEach(attr => {
                    if (campo[attr] !== null && campo[attr] !== undefined && campo[attr] !== "") {
                        // Para booleanos (required)
                        if (attr === "required" && campo[attr] === true) field.required = true;
                        else if (attr !== "required") field.setAttribute(attr, campo[attr]);
                    }
                });
            }

            fieldWrapper.appendChild(label);
            fieldWrapper.appendChild(field);
            fieldSetDiv.appendChild(fieldWrapper);
        });

        container.appendChild(fieldSetDiv);
    });

    const submitBtn = document.createElement("button");
    submitBtn.type = "submit";
    submitBtn.innerHTML = "Enviar";
    submitBtn.className = "bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md font-semibold transition-colors";

    container.appendChild(submitBtn);
}


function hydrateForm(oldField) {
    for (const [name, value] of Object.entries(oldField)) {
        if (Array.isArray(value)) {
            const checkboxes = document.querySelectorAll(`input[name="${name}[]"]`);
            checkboxes.forEach(checkbox => {
                if (value.includes(checkbox.value)) {
                    checkbox.checked = true;
                }
            });
        } 
        else {
            const radio = document.querySelector(`input[type="radio"][name="${name}"][value="${value}"]`);
            if (radio) {
                radio.checked = true;
            } else {
                const field = document.querySelector(`[name="${name}"]`);
                if (field) {
                    field.value = value;
                }
            }
        }
    }
}

function showErrors(errores) {
    for (const [name, mensaje] of Object.entries(errores)) {
        const fieldWrapper = document.querySelector(`[data-field-name="${name}"]`);
        if (fieldWrapper) {
            const errorDiv = document.createElement("div");
            errorDiv.className = "text-red-600 text-sm mt-1";
            errorDiv.textContent = mensaje;
            fieldWrapper.appendChild(errorDiv);
            
            const field = fieldWrapper.querySelector('input, textarea, select, div');
            if (field) {
                field.classList.add('border-red-500');
                field.classList.remove('border-gray-300');
            }
        }
    }
}