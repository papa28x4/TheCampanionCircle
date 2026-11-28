document.querySelectorAll('form[data-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const status = form.querySelector('.form-status');
        const submit = form.querySelector('button[type="submit"]');

        console.log('Submitting form', form);
        console.log('status', status);
        console.log('submit', submit);

        // clear previous errors
        form.querySelectorAll('.error').forEach(el => { el.hidden = true; el.textContent = ''; });

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        submit.disabled = true;
        const original = submit.textContent;
        submit.textContent = 'Sending…';

        try {
            const res = await fetch('/enquiries', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
            });

            const json = await res.json();

            if (res.status === 422) {
                Object.entries(json.errors || {}).forEach(([field, messages]) => {
                    const err = form.querySelector(`#e-${field}-err`);
                    if (err) {
                        err.textContent = messages[0];
                        err.hidden = false;
                    }
                });
                status.textContent = 'Please check the highlighted fields.';
                status.hidden = false;
                return;
            }

            if (!res.ok) throw new Error(json.message || 'Something went wrong.');

            form.reset();
            status.textContent = json.message;
            status.hidden = false;
            status.classList.add('success');
        } catch (err) {
            status.textContent = 'Sorry, we could not send your enquiry. Please try again or call us.';
            status.hidden = false;
            console.error(err);
        } finally {
            submit.disabled = false;
            submit.textContent = original;
        }
    });
});