@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-credit-pay.css') }}?v=1">

<div id="app">
    <div class="page-wrapper">
        <div class="content oxp">

            <!-- Page Header -->
            <div class="page-header">
                <h4 class="page-title">Pay Credit Balance</h4>
                <p class="oxp-sub">Collect an outside salesman's outstanding credit, split across one or more payment
                    methods.</p>
            </div>

            <div class="row">
                <!-- ================= Steps ================= -->
                <div class="col-lg-7 col-xl-8">

                    <!-- Step 1: salesman -->
                    <div class="oxp-step oxp-anim" :class="{ done: selectedSalesmanId }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="selectedSalesmanId" class="ti ti-check"></i><template
                                    v-else>1</template></span>
                            <div>
                                <h5>Choose salesman</h5>
                                <small>Outside salesman who is paying</small>
                            </div>
                        </div>
                        <div class="oxp-field">
                            <div class="oxp-input">
                                <i class="ti ti-user-dollar"></i>
                                <select class="form-select" v-model="selectedSalesmanId" @change="onSalesmanChange"
                                    required>
                                    <option value="">Select salesman</option>
                                    <option v-for="s in salesmanList" :key="s.id" :value="s.id">
                                        @{{ s.name }}@{{ s.phone ? ' (' + s.phone + ')' : '' }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="oxp-cust" v-if="selectedSalesman">
                            <span class="oxp-avatar">@{{ initials(selectedSalesman.name) }}</span>
                            <div class="oxp-cust-info">
                                <b>@{{ selectedSalesman.name }}</b>
                                <span v-if="selectedSalesman.phone"><i
                                        class="ti ti-phone"></i>@{{ selectedSalesman.phone }}</span>
                                <span v-if="balanceLoading"><i class="ti ti-loader"></i>Loading balance...</span>
                            </div>
                            <a v-if="selectedSalesman.phone" :href="'tel:' + selectedSalesman.phone"
                                class="oxp-cust-link"><i class="ti ti-phone-call"></i>Call</a>
                        </div>
                    </div>

                    <!-- Step 2: details -->
                    <div class="oxp-step oxp-anim" style="animation-delay:70ms"
                        :class="{ locked: !selectedSalesmanId, done: payment_date }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="selectedSalesmanId && payment_date"
                                    class="ti ti-check"></i><template v-else>2</template></span>
                            <div>
                                <h5>Payment details</h5>
                                <small>When it was paid</small>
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
                            <div class="col-md-8 oxp-field">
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
                        :class="{ locked: !selectedSalesmanId, done: totalPayment > 0 && paymentRowsValid && !overPaid }">
                        <div class="oxp-step-head">
                            <span class="oxp-step-num"><i v-if="totalPayment > 0 && paymentRowsValid && !overPaid"
                                    class="ti ti-check"></i><template v-else>3</template></span>
                            <div>
                                <h5>Payment methods</h5>
                                <small>Pick a method and amount. Add more to split the payment.</small>
                            </div>
                        </div>

                        <div class="oxp-hint" v-if="!selectedSalesmanId">
                            <i class="ti ti-user-search"></i>Choose a salesman first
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
                                            placeholder="0.00" step="0.01" min="0">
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
                        <div class="oxp-sum-top" :class="{ due: salesmanBalance > 0 }">
                            <span><i class="ti ti-coin"></i>Credit balance</span>
                            <h3><small>SR</small>@{{ money(salesmanBalance) }}</h3>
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
                                    @{{ money(totalPayment - salesmanBalance) }}</span>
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
                                <li :class="{ ok: selectedSalesmanId }"><i class="ti ti-circle-check"></i>Salesman
                                    selected</li>
                                <li :class="{ ok: payment_date }"><i class="ti ti-circle-check"></i>Payment date</li>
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
            salesmanList: [],
            selectedSalesmanId: '',
            salesmanBalance: 0,
            balanceLoading: false,
            payment_date: '',
            description: '',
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
                return this.paymentModes.reduce((total, payment) => total + (parseFloat(payment.amount) || 0), 0);
            },
            remainingBalance() {
                return Math.max(0, this.salesmanBalance - this.totalPayment);
            },
            overPaid() {
                return this.totalPayment - this.salesmanBalance > 0.0001;
            },
            paidPct() {
                if (!this.salesmanBalance) return this.totalPayment > 0 ? 100 : 0;
                return Math.min(100, (this.totalPayment / this.salesmanBalance) * 100);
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
            selectedSalesman() {
                if (!this.selectedSalesmanId) return null;
                return this.salesmanList.find(s => s.id == this.selectedSalesmanId) || null;
            },
            canProcessPayment() {
                return this.selectedSalesmanId &&
                    this.payment_date &&
                    this.totalPayment > 0 &&
                    !this.overPaid &&
                    this.paymentRowsValid;
            }
        },
        mounted() {
            this.getLoggedUserInfo();
            this.getOutsideSalesmanList();
            this.payment_date = this.getCurrentDate();
        },
        methods: {
            onSalesmanChange() {
                this.paymentModes = [{
                    payment_mode: '',
                    amount: 0
                }];
                this.getSalesmanBalance();
            },
            getSalesmanBalance() {
                if (!this.selectedSalesmanId) {
                    this.salesmanBalance = 0;
                    return;
                }
                this.balanceLoading = true;
                axios.get('/api/outside-salesman-balance', {
                    params: {
                        selectedSalesmanId: this.selectedSalesmanId
                    }
                }).then(response => {
                    this.salesmanBalance = parseFloat(response.data.data) || 0;
                    this.balanceLoading = false;
                }).catch(error => {
                    console.error('Error loading balance:', error);
                    Vue.$toast.error('Failed to load salesman balance.', 'Error');
                    this.balanceLoading = false;
                });
            },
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
                const others = this.paymentModes.reduce((t, p, i) => i === index ? t : t + (parseFloat(p.amount) ||
                    0), 0);
                return Math.max(0, this.salesmanBalance - others);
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
                    const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', userImage ? this.base_url + '/storage/' + userImage : defaultImg);
                    $('#user_image_header').attr('src', userImage ? this.base_url + '/storage/' + userImage :
                        defaultImg);
                }
            },
            getOutsideSalesmanList() {
                axios.get('/api/outside-salesman-list', {
                    params: {
                        platform: 'api'
                    }
                }).then(response => {
                    const payload = response.data.data || response.data || {};
                    this.salesmanList = payload.salesmen || payload || [];
                }).catch(error => {
                    console.error('Error loading salesmen:', error);
                    Vue.$toast.error('Failed to load salesmen.', 'Error');
                });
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
                }
            },
            processPayment() {
                if (!this.canProcessPayment) {
                    Vue.$toast.error('Please fill all payment details correctly.', 'Error');
                    return;
                }
                if (this.totalPayment > this.salesmanBalance) {
                    Vue.$toast.error('Payment amount cannot exceed credit balance.', 'Error');
                    return;
                }

                this.loading = true;

                const paymentData = {
                    salesman_id: this.selectedSalesmanId,
                    // record the logged-in admin (previously always sent 1)
                    user_id: this.logged_user_id || 1,
                    date: this.payment_date,
                    description: this.description,
                    payment_modes: this.paymentModes.filter(p => p.payment_mode && p.amount > 0)
                };

                axios.post("/api/pay-outside-credit-balance", paymentData)
                    .then(response => {
                        if (response.data.code === 0) {
                            Vue.$toast.success(response.data.message || 'Payment processed successfully.',
                                'Success');
                            this.resetForm();
                            this.getOutsideSalesmanList();
                        } else {
                            Vue.$toast.error(response.data.message || 'Failed to process payment.', 'Error');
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
                return today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(
                    today.getDate()).padStart(2, '0');
            },
            resetForm() {
                this.selectedSalesmanId = '';
                this.salesmanBalance = 0;
                this.payment_date = this.getCurrentDate();
                this.description = '';
                this.paymentModes = [{
                    payment_mode: '',
                    amount: 0
                }];
            }
        }
    });
</script>
@endsection
