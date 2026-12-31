@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-credit-pay.css') }}?v=1">

<div id="app">
    <div class="page-wrapper">
        <div class="content oxp">

            <!-- Page Header -->
            <div class="page-header">
                <h4 class="page-title">Pay Credit Balance</h4>
                <p class="oxp-sub">Collect an outstanding balance from a customer, split across one or more payment
                    methods.</p>
            </div>

            <div class="row">
                <!-- ================= Steps ================= -->
                <div class="col-lg-7 col-xl-8">

                    <!-- Step 1: customer -->
                    <div class="oxp-step oxp-anim" :class="{ done: selectedCustomerId }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="selectedCustomerId" class="ti ti-check"></i><template
                                    v-else>1</template></span>
                            <div>
                                <h5>Choose customer</h5>
                                <small>Search by name or phone number</small>
                            </div>
                        </div>
                        <div class="oxp-field">
                            <div class="oxp-cust-search">
                                <i class="ti ti-search"></i>
                                <select class="select2 form-control" id="select2-placeholder-single">
                                    <option value="">-- Select Customer --</option>
                                </select>
                            </div>
                        </div>
                        <div class="oxp-cust" v-if="selectedCustomer">
                            <span class="oxp-avatar">@{{ initials(selectedCustomer.customer_name) }}</span>
                            <div class="oxp-cust-info">
                                <b>@{{ selectedCustomer.customer_name }}</b>
                                <span v-if="selectedCustomer.customer_code"><i
                                        class="ti ti-hash"></i>@{{ selectedCustomer.customer_code }}</span>
                                <span v-if="selectedCustomer.phone_number"><i
                                        class="ti ti-phone"></i>@{{ selectedCustomer.phone_number }}</span>
                            </div>
                            <a :href="customerInfoUrl.replace('__ID__', selectedCustomer.id)" target="_blank"
                                class="oxp-cust-link"><i class="ti ti-external-link"></i>View history</a>
                        </div>
                    </div>

                    <!-- Step 2: details -->
                    <div class="oxp-step oxp-anim" style="animation-delay:70ms"
                        :class="{ locked: !selectedCustomerId, done: payment_date && employee_id }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="payment_date && employee_id"
                                    class="ti ti-check"></i><template v-else>2</template></span>
                            <div>
                                <h5>Payment details</h5>
                                <small>When it was paid and who collected it</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 oxp-field">
                                <label>Payment date <span class="req">*</span></label>
                                <div class="oxp-input">
                                    <i class="ti ti-calendar"></i>
                                    <input type="date" class="form-control" v-model="payment_date" required>
                                </div>
                            </div>
                            <div class="col-md-4 oxp-field">
                                <label>Collected by <span class="req">*</span></label>
                                <div class="oxp-input">
                                    <i class="ti ti-user-check"></i>
                                    <select class="form-select" v-model="employee_id">
                                        <option value="">Select employee</option>
                                        <option v-for="employee in employeesList" :key="employee.id"
                                            :value="employee.id">@{{ employee.name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 oxp-field">
                                <label>Description</label>
                                <div class="oxp-input">
                                    <i class="ti ti-notes"></i>
                                    <input type="text" class="form-control" v-model="description"
                                        placeholder="Optional note">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: payment split -->
                    <div class="oxp-step oxp-anim" style="animation-delay:140ms"
                        :class="{ locked: !selectedCustomerId, done: totalPayment > 0 && paymentRowsValid && !overPaid }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="totalPayment > 0 && paymentRowsValid && !overPaid"
                                    class="ti ti-check"></i><template v-else>3</template></span>
                            <div>
                                <h5>Payment methods</h5>
                                <small>Pick a method and amount. Add more to split the payment.</small>
                            </div>
                        </div>

                        <div class="oxp-hint" v-if="!selectedCustomerId">
                            <i class="ti ti-user-search"></i>Choose a customer first
                        </div>

                        <template v-else>
                            <div class="oxp-pay-row" v-for="(payment, index) in paymentModes" :key="'pm' + index">
                                <div class="oxp-pay-row-head">
                                    <span>Payment @{{ index + 1 }}</span>
                                    <button type="button" class="oxp-del" v-if="paymentModes.length > 1"
                                        @click="removePaymentMode(index)" title="Remove"><i
                                            class="ti ti-trash"></i></button>
                                </div>
                                <div class="oxp-modes">
                                    <button type="button" class="oxp-mode" v-for="m in modeOptions" :key="m.value"
                                        :style="{ '--c': m.color }"
                                        :class="{ active: payment.payment_mode === m.value }"
                                        @click="payment.payment_mode = m.value">
                                        <i :class="'ti ' + m.icon"></i>@{{ m.label }}
                                    </button>
                                </div>
                                <div class="oxp-amount">
                                    <div class="oxp-input">
                                        <b>SR</b>
                                        <input type="number" class="form-control" v-model="payment.amount"
                                            placeholder="0.00" step="0.01" min="0" @input="calculateTotal">
                                    </div>
                                    <button type="button" class="oxp-quick" v-if="remainingForRow(index) > 0"
                                        @click="payment.amount = remainingForRow(index).toFixed(2)">
                                        <i class="ti ti-wand"></i> Fill SR @{{ formatCurrency(remainingForRow(index)) }}
                                    </button>
                                </div>
                            </div>

                            <button type="button" class="oxp-add" @click="addPaymentMode">
                                <i class="ti ti-plus"></i>Add another payment method
                            </button>
                        </template>
                    </div>
                </div>

                <!-- ================= Summary ================= -->
                <div class="col-lg-5 col-xl-4">
                    <div class="oxp-summary oxp-anim" style="animation-delay:100ms">
                        <div class="oxp-sum-top" :class="{ due: customerBalance > 0 }">
                            <span><i class="ti ti-coin"></i>Credit balance</span>
                            <h3><small>SR</small>@{{ money(customerBalance) }}</h3>
                        </div>
                        <div class="oxp-sum-body">
                            <div class="oxp-sum-line paid">
                                <span>Paying now</span><b>SR @{{ money(totalPayment) }}</b>
                            </div>
                            <div class="oxp-progress" :class="{ over: overPaid }">
                                <span :style="{ width: paidPct + '%' }"></span>
                            </div>
                            <div class="oxp-progress-label">
                                <span>@{{ paidPct.toFixed(0) }}% of balance</span>
                                <span v-if="overPaid" class="text-danger fw-semibold">Over by SR
                                    @{{ money(totalPayment - customerBalance) }}</span>
                            </div>
                            <div class="oxp-sum-line left">
                                <span>Remaining after payment</span><b>SR @{{ money(remainingBalance) }}</b>
                            </div>

                            <div class="oxp-split" v-if="splitSummary.length">
                                <div v-for="s in splitSummary" :key="'ss' + s.label">
                                    <span>@{{ s.label }}</span><b>SR @{{ money(s.amount) }}</b>
                                </div>
                            </div>

                            <ul class="oxp-check">
                                <li :class="{ ok: selectedCustomerId }"><i class="ti ti-circle-check"></i>Customer
                                    selected</li>
                                <li :class="{ ok: payment_date }"><i class="ti ti-circle-check"></i>Payment date</li>
                                <li :class="{ ok: employee_id }"><i class="ti ti-circle-check"></i>Collected by</li>
                                <li :class="{ ok: totalPayment > 0 && paymentRowsValid }"><i
                                        class="ti ti-circle-check"></i>Every payment has a method and amount</li>
                                <li :class="overPaid ? 'bad' : (totalPayment > 0 ? 'ok' : '')"><i class="ti"
                                        :class="overPaid ? 'ti-alert-circle' : 'ti-circle-check'"></i>Not more than the
                                    balance</li>
                            </ul>

                            <button type="button" class="oxp-btn" @click="processPayment"
                                :disabled="!canProcessPayment || loading">
                                <span v-if="loading" class="oxp-spin"></span>
                                <i v-else class="ti ti-cash"></i>
                                @{{ loading ? 'Processing...' : 'Process payment' }}
                            </button>
                            <button type="button" class="oxp-reset" @click="resetForm"><i class="ti ti-reload"></i>
                                Reset</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    var app = new Vue({
        el: '#app',
        data: {
            base_url: "{{ url('/') }}",
            customerInfoUrl: "{{ route('customer.info', '__ID__') }}",
            customersList: [],
            selectedCustomerId: '',
            customerBalance: 0,
            payment_date: '',
            description: '',
            employee_id: '',
            employeesList: [],
            paymentModes: [{
                payment_mode: '',
                amount: 0
            }],
            modeOptions: [{
                    value: "{{ config('constants.CASH') }}",
                    label: 'Cash',
                    icon: 'ti-cash',
                    color: '#0f9d63'
                },
                {
                    value: "{{ config('constants.BANK_TRANSFER_ALRAJHI') }}",
                    label: 'Transfer Alrajhi',
                    icon: 'ti-building-bank',
                    color: '#7e57c2'
                },
                {
                    value: "{{ config('constants.BANK_TRANSFER_SAB') }}",
                    label: 'Transfer SAB',
                    icon: 'ti-building-bank',
                    color: '#0891b2'
                },
                {
                    value: "{{ config('constants.POS_ALRAJHIS') }}",
                    label: 'POS Alrajhi',
                    icon: 'ti-credit-card',
                    color: '#f59e0b'
                },
                {
                    value: "{{ config('constants.POS_SAB') }}",
                    label: 'POS SAB',
                    icon: 'ti-credit-card',
                    color: '#1f8de8'
                },
            ],
            loading: false,
            logged_user_id: '',
        },
        computed: {
            totalPayment() {
                return this.paymentModes.reduce((total, payment) => {
                    return total + (parseFloat(payment.amount) || 0);
                }, 0);
            },
            remainingBalance() {
                return Math.max(0, this.customerBalance - this.totalPayment);
            },
            overPaid() {
                return this.totalPayment - this.customerBalance > 0.0001;
            },
            paidPct() {
                if (!this.customerBalance) return this.totalPayment > 0 ? 100 : 0;
                return Math.min(100, (this.totalPayment / this.customerBalance) * 100);
            },
            paymentRowsValid() {
                return this.paymentModes.every(p => p.payment_mode && parseFloat(p.amount) > 0);
            },
            splitSummary() {
                const map = {};
                this.paymentModes.forEach(p => {
                    const amt = parseFloat(p.amount) || 0;
                    if (!p.payment_mode || amt <= 0) return;
                    const opt = this.modeOptions.find(m => m.value === p.payment_mode);
                    const label = opt ? opt.label : p.payment_mode;
                    map[label] = (map[label] || 0) + amt;
                });
                return Object.keys(map).map(label => ({
                    label,
                    amount: map[label]
                }));
            },
            selectedCustomer() {
                if (!this.selectedCustomerId) return null;
                return this.customersList.find(c => c.id == this.selectedCustomerId) || null;
            },
            canProcessPayment() {
                return this.selectedCustomerId &&
                    this.payment_date &&
                    this.employee_id &&
                    this.totalPayment > 0 &&
                    !this.overPaid &&
                    this.paymentRowsValid;
            }
        },
        mounted() {
            this.getLoggedUserInfo();
            this.getCustomerList();
            this.getEmployeesList();
            this.payment_date = this.getCurrentDate();
        },
        watch: {
            selectedCustomerId(newVal) {
                this.loadCustomerBalance();
            }
        },
        methods: {
            formatCurrency(value) {
                if (!value) return '0.00';
                return parseFloat(value).toFixed(2);
            },
            money(value) {
                const n = parseFloat(value) || 0;
                return n.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },
            initials(name) {
                if (!name) return '?';
                return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
            },
            // balance still to cover, ignoring this row's own amount
            remainingForRow(index) {
                const others = this.paymentModes.reduce((t, p, i) => i === index ? t : t + (parseFloat(p
                    .amount) || 0), 0);
                return Math.max(0, this.customerBalance - others);
            },

            getLoggedUserInfo() {
                const userJson = window.localStorage.getItem('user');
                if (userJson) {
                    const user = JSON.parse(userJson);
                    this.logged_user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === "superadmin") {
                        $('#user_type').text('Super Admin');
                    }
                    let userImage = user.data.user_image;
                    if (userImage) {
                        $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                        $('#user_image_header').attr('src', this.base_url + '/storage/' + userImage);
                    } else {
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', defaultImg);
                        $('#user_image_header').attr('src', defaultImg);
                    }
                } else {
                    this.userId = 1;
                }
            },
            getCustomerList() {
                axios.get('/api/customer/list', {
                    params: {
                        platform: 'api'
                    }
                }).then(response => {
                    const payload = response.data.data || response.data || {};
                    const rawCustomers = payload.customers || payload || [];
                    this.customersList = rawCustomers.map(customer => ({
                        ...customer,
                        customer_name: customer.customer_name || customer.name || '',
                        phone_number: customer.phone_number || ''
                    }));
                    this.$nextTick(() => {
                        this.initSelect2();
                    });
                }).catch(error => {
                    console.error('Error loading customers:', error);
                    Vue.$toast.error('Failed to load customers.', 'Error');
                });
            },
            initSelect2() {
                const $sel = $('#select2-placeholder-single');
                if ($sel.hasClass('select2-hidden-accessible')) {
                    $sel.select2('destroy');
                }
                $sel.find('option:not([value=""])').remove();

                $sel.select2({
                    placeholder: 'Search customer by name or phone',
                    allowClear: true,
                    width: '100%',
                    minimumInputLength: 0,
                    data: this.customersList.map(customer => ({
                        id: customer.id,
                        text: `${customer.customer_name} (${customer.phone_number})`
                    }))
                });

                // namespaced so re-initialising after a payment doesn't stack handlers
                $sel.off('change.oxp').on('change.oxp', (e) => {
                    this.selectedCustomerId = e.target.value;
                });
            },
            loadCustomerBalance() {
                if (!this.selectedCustomerId) {
                    this.customerBalance = 0;
                    return;
                }

                const customer = this.customersList.find(c => c.id == this.selectedCustomerId);
                if (customer) {
                    this.customerBalance = parseFloat(customer.balance_amount || 0);
                } else {
                    axios.get('/api/customer-details/list', {
                        params: {
                            customer_id: this.selectedCustomerId,
                            platform: 'api'
                        }
                    }).then(response => {
                        if (response.data.code === 0 && response.data.data.customer) {
                            this.customerBalance = parseFloat(response.data.data.customer
                                .balance_amount || 0);
                        }
                    }).catch(error => {
                        console.error('Error loading customer balance:', error);
                    });
                }
            },
            addPaymentMode() {
                this.paymentModes.push({
                    payment_mode: '',
                    amount: 0
                });
            },
            removePaymentMode(index) {
                if (this.paymentModes.length > 1) {
                    this.paymentModes.splice(index, 1);
                    this.calculateTotal();
                }
            },
            calculateTotal() {
                // handled by computed properties
            },
            processPayment() {
                if (!this.canProcessPayment) {
                    Vue.$toast.error('Please fill all payment details correctly.', 'Error');
                    return;
                }

                if (this.totalPayment > this.customerBalance) {
                    Vue.$toast.error('Payment amount cannot exceed credit balance.', 'Error');
                    return;
                }

                this.loading = true;

                const paymentData = {
                    customer_id: this.selectedCustomerId,
                    user_id: 1,
                    date: this.payment_date,
                    description: this.description,
                    collected_by: this.employee_id,
                    payment_modes: this.paymentModes.filter(p => p.payment_mode && p.amount > 0)
                };

                axios.post("/api/pay-credit-balance", paymentData)
                    .then(response => {
                        if (response.data.code === 0) {
                            Vue.$toast.success(response.data.message || 'Payment processed successfully.',
                                'Success');
                            this.resetForm();
                            this.getCustomerList();
                        } else {
                            Vue.$toast.error(response.data.message || 'Failed to process payment.',
                                'Error');
                        }
                        this.loading = false;
                    })
                    .catch(error => {
                        console.error('Error processing payment:', error);
                        const msg = error.response && error.response.data && error.response.data.message;
                        Vue.$toast.error(msg || 'Failed to process payment.', 'Error');
                        this.loading = false;
                    });
            },
            getCurrentDate() {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            },
            getEmployeesList() {
                axios.get('/api/get-users', {
                    params: {
                        platform: 'api',
                        user_type: ['salesman', 'sales_executive', 'superadmin', 'admin']
                    }
                }).then((response) => {
                    if (response.data.code === 0) {
                        this.employeesList = response.data.data || [];
                    }
                }).catch((error) => {
                    console.error('Error loading employees:', error);
                });
            },
            resetForm() {
                this.selectedCustomerId = '';
                this.customerBalance = 0;
                this.payment_date = this.getCurrentDate();
                this.description = '';
                this.employee_id = '';
                this.paymentModes = [{
                    payment_mode: '',
                    amount: 0
                }];
                $('#select2-placeholder-single').val(null).trigger('change');
            }
        }
    });
</script>
@endsection
