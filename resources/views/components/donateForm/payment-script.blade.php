@push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const typeIdInput = document.getElementById('type_id');
                const paymentRadios = document.querySelectorAll('input[name="method"]');
                const paymentDetails = document.querySelectorAll('.payment-details');

                const typeIdMap = {
                    'kpay': 4,
                    'wavepay': 5,
                    'bank': 6,
                    'cash': 7
                };

                function updatePaymentDetails() {
                    const selectedMethod = document.querySelector('input[name="method"]:checked');
                    if (!selectedMethod) return;

                    typeIdInput.value = typeIdMap[selectedMethod.value] || '';

                    paymentDetails.forEach(section => {
                        if (section.dataset.method === selectedMethod.value) {
                            section.classList.remove('hidden');
                        } else {
                            section.classList.add('hidden');
                        }
                    });
                }

                updatePaymentDetails();

                paymentRadios.forEach(radio => {
                    radio.addEventListener('change', updatePaymentDetails);
                });
            });
        </script>
    @endpush
