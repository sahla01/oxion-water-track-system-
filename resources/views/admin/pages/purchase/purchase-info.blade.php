@extends('admin.layout.base')
@section('main-content')
<div id="app">
    <div class="page-wrapper">
        <div class="content">
            <a href="{{ route('purchase.index') }}" class="btn btn-outline-primary mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-chevrons-left">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M11 7l-5 5l5 5" />
                    <path d="M17 7l-5 5l5 5" />
                </svg>Back
            </a>

            <div class="content">

                <div class="card">

                    <div class="card-body">

                        <!-- Purchase Ref No, Purchase Date, Supplier, Remarks -->
                        <div class="row border-bottom mb-4 pb-4">

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Purchase Ref.No *</label>
                                <input type="text" v-model="purchase_no"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Purchase Date *</label>
                                <input type="date" v-model="purchase_date"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="text"
                                    :value="supplier_name"
                                    class="form-control"
                                    readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Remarks</label>
                                <textarea v-model="remarks" class="form-control" readonly
                                    rows="1"></textarea>
                            </div>

                        </div>

                        <!-- Product Details -->
                        <h5 class="mb-3">Product Details</h5>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Unit Price</th>

                                        <th>Total</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(row, index) in product_rows" :key="index">
                                        <td>
                                            <input type="text"
                                                :value="row.product_name"
                                                class="form-control"
                                                readonly>
                                        </td>

                                        <td>
                                            <input type="number"
                                                :value="row.qty"
                                                class="form-control"
                                                readonly>
                                        </td>

                                        <td>
                                            <input type="number"
                                                :value="row.unit_price"
                                                class="form-control"
                                                readonly>
                                        </td>

                                        <td>
                                            <input type="text"
                                                :value="Number(row.total).toFixed(2)"
                                                class="form-control"
                                                readonly>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Payment Details -->
                        <h5 class="mt-4 mb-3">Payment Details</h5>

                        <div class="row justify-content-end">

                            <div class="col-lg-8">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Amount Paid</th>
                                            <th>Payment Mode</th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-for="(row, index) in payment_rows" :key="index">

                                            <td>
                                                <input type="number"
                                                    v-model.number="row.amount_taken"
                                                    class="form-control"
                                                    disabled
                                                    step="0.01">
                                            </td>

                                            <td>
                                                <select v-model="row.payment_mode"
                                                    class="form-select"
                                                    disabled>
                                                    <option :value="row.payment_mode">@{{row.payment_mode}}</option>
                                                    <!-- <option value="{{ config('constants.CASH') }}">Cash</option>
                                                    <option value="{{ config('constants.CREDIT') }}">Credit</option>
                                                    <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">TRANSFER ALRAJHI</option>
                                                    <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">TRANSFER SAB</option>
                                                    <option value="{{ config('constants.POS_ALRAJHIS') }}">POS ALRAJHIS</option>
                                                    <option value="{{ config('constants.POS_SAB') }}">POS SAB</option> -->
                                                </select>
                                            </td>


                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-lg-4">
                                <div class="d-flex justify-content-between mt-3">
                                    <strong>Grand Total</strong>
                                    <strong>₹ @{{ grandTotal.toFixed(2) }}</strong>
                                </div>
                            </div>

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
    Vue.use(window["vue-js-modal"].default);
    var app = new Vue({
        el: '#app',
        data: {
            loading: false,
            base_url: "{{ url('/') }}",

            purchaseData: @json($purchase),

            purchase_no: '',
            invoice_number: '',
            purchase_date: '',
            supplier_name: '',
            supplier_id: '',
            remarks: '',

            product_rows: [],
            payment_rows: [],


            modelHeading: '',
            modelBtn: '',


        },
        mounted() {

            this.getLoggedUserInfo();
            this.loadPurchaseData();
        },
        computed: {
            grandTotal() {
                return this.product_rows.reduce((sum, row) => {
                    return sum + (Number(row.total) || 0);
                }, 0);
            }
        },
        methods: {

            // loadPurchaseData() {
            //     const data = this.purchaseData;

            //     if (!data) {
            //         return;
            //     }

            //     // Purchase details
            //     this.purchase_no = data.purchase_no || '';
            //     this.invoice_number = data.invoice_number || '';
            //     this.purchase_date = data.purchase_date ?
            //         data.purchase_date.substring(0, 10) :
            //         '';

            //     this.supplier_id = data.supplier_id || '';
            //     this.remarks = data.remarks || '';
            //     this.id = data.id;

            //     // Purchase items
            //     this.product_rows = (data.purchase_item || []).map(item => ({
            //         product_id: item.product_id,
            //         product_name: item.product_name,
            //         qty: parseFloat(item.qty) || 0,
            //         unit_price: parseFloat(item.unit_price) || 0,
            //         tax_id: item.tax_id || 0
            //     }));



            //     // Purchase payments
            //     this.payment_rows = (data.purchase_payment || []).map(payment => ({
            //         payment_id: payment.id,
            //         amount_taken: parseFloat(payment.amount_taken) || 0,
            //         payment_mode: payment.payment_mode || '',
            //         disabled: false
            //     }));

            //     console.log('Purchase data:', data);
            // },


            getLoggedUserInfo() {
                const userJson = window.localStorage.getItem('user');
                if (userJson) {
                    const user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === "super_admin") {
                        $('#user_type').text('Super Admin');
                    }
                    let userImage = user.data.user_image;
                    if (userImage) {
                        $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                        $('#user_image_header').attr('src', this.base_url + '/storage/' +
                            userImage);
                    } else {
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', defaultImg);
                        $('#user_image_header').attr('src', defaultImg);
                    }
                }
            },



            loadPurchaseData() {
                const data = this.purchaseData;

                if (!data) return;

                // Purchase details
                this.purchase_no = data.purchase_no || '';
                this.invoice_number = data.invoice_number || '';
                this.purchase_date = data.purchase_date ?
                    data.purchase_date.substring(0, 10) :
                    '';

                this.supplier_id = data.supplier_id || '';
                this.supplier_name = data.supplier?.supplier_name || '';
                this.remarks = data.remarks || '';

                // Product details
                this.product_rows = (data.purchase_item || []).map(item => ({
                    product_id: item.product_id,
                    product_name: item.product?.product_name || 'h',
                    qty: parseFloat(item.qty) || 0,
                    unit_price: parseFloat(item.unit_price) || 0,
                    tax_id: item.tax_id || 0,
                    total: parseFloat(item.total) || (
                        (parseFloat(item.qty) || 0) *
                        (parseFloat(item.unit_price) || 0)
                    )
                }));

                // Payment details
                this.payment_rows = (data.purchase_payment || []).map(payment => ({
                    payment_id: payment.id,
                    amount_taken: parseFloat(payment.amount_taken) || 0,
                    payment_mode: payment.payment_mode || ''
                }));

                console.log('Purchase data:', data);
            },


        },


    });
</script>
@endsection