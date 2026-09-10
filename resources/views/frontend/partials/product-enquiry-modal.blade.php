<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('.product-enquiry-trigger');

        if (!trigger || typeof Swal === 'undefined') {
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: 'Product Enquiry',
            html: `
                <p class="product-enquiry-name">${escapeHtml(trigger.dataset.productName || '')}</p>
                <input id="productEnquiryName" class="swal2-input" placeholder="Your name">
                <input id="productEnquiryMobile" class="swal2-input" type="tel" placeholder="Mobile number">
                <input id="productEnquiryEmail" class="swal2-input" type="email" placeholder="Email address">
                <textarea id="productEnquiryMessage" class="swal2-textarea" placeholder="Your message"></textarea>
            `,
            confirmButtonText: 'Submit Enquiry',
            showCancelButton: true,
            cancelButtonText: 'Cancel',
            focusConfirm: false,
            customClass: {
                popup: 'product-enquiry-swal'
            },
            preConfirm: function () {
                const name = document.getElementById('productEnquiryName').value.trim();
                const mobile = document.getElementById('productEnquiryMobile').value.trim();
                const email = document.getElementById('productEnquiryEmail').value.trim();
                const message = document.getElementById('productEnquiryMessage').value.trim();

                if (!name || !mobile || !email || !message) {
                    Swal.showValidationMessage('Please fill all fields.');
                    return false;
                }

                return { name, mobile, email, message };
            }
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            Swal.showLoading();

            fetch('{{ route('product.enquiry.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: trigger.dataset.productId,
                    ...result.value
                })
            })
                .then(async function (response) {
                    const responseText = await response.text();
                    let data;

                    try {
                        data = JSON.parse(responseText);
                    } catch (parseError) {
                        throw new Error('Your enquiry was submitted, but the server returned an invalid response.');
                    }

                    if (!response.ok) {
                        throw new Error(data.message || Object.values(data.errors || {}).flat().join('<br>') || 'Unable to submit enquiry.');
                    }

                    if (!data.success) {
                        throw new Error(data.message || 'Unable to submit enquiry.');
                    }

                    return data;
                })
                .then(function (data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Enquiry Sent',
                        text: data.message,
                        customClass: { popup: 'product-enquiry-swal' }
                    });
                })
                .catch(function (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Send',
                        text: error.message,
                        customClass: { popup: 'product-enquiry-swal' }
                    });
                });
        });
    });

    function escapeHtml(value) {
        return value.replace(/[&<>'"]/g, function (character) {
            return {
                '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
            }[character];
        });
    }
});
</script>
