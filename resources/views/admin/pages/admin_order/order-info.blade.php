@extends('admin.layout.base')
@section('main-content')
<div id="app">
    <div class="page-wrapper">
        <div class="content">
            <a href="{{ route('admin-order.index') }}" class="btn btn-outline-primary mb-3">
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
                                <label class="form-label">Order No *</label>
                                <input type="text" v-model="order_no"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Delivered Date *</label>
                                <input type="date" v-model="delivered_date"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Customer</label>
                                <input type="text"
                                    :value="customer_name"
                                    class="form-control"
                                    readonly>
                            </div>

                            <!-- <div class="col-md-3 mb-3">
                                <label class="form-label">Remarks</label>
                                <textarea v-model="remarks" class="form-control" readonly
                                    rows="1"></textarea>
                            </div> -->

                        </div>

                        <!-- Product Details -->
                        <h5 class="mb-3">Product Details</h5>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <colgroup>
                                    <col style="width: 52%">
                                    <col style="width: 16%">
                                    <col style="width: 16%">
                                    <col style="width: 16%">
                                </colgroup>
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
                                                :value="row.quantity"
                                                class="form-control"
                                                readonly>
                                        </td>

                                        <td>
                                            <input type="number"
                                                :value="row.price"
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
                        <hr>

                        <div class="row align-items-center">
                            <div class="col-lg-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Grand Total</strong>
                                    <strong>₹ @{{ grandTotal.toFixed(2) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <table class="table align-middle">
                                <colgroup>
                                    <col style="width: 12%">
                                    <col style="width: 18%">
                                    <col style="width: 18%">
                                    <col style="width: 52%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>Amount Paid</th>
                                        <th>Payment Mode</th>
                                        <th>Payment Date</th>
                                        <th>Description</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(row, index) in payment_rows" :key="index">

                                        <td>
                                            <input type="number"
                                                v-model.number="row.paid_amount"
                                                class="form-control"
                                                readonly
                                                step="0.01">
                                        </td>

                                        <td>
                                            <select v-model="row.payment_mode"
                                                class="form-select"
                                                disabled>
                                                <option :value="row.payment_mode">@{{row.payment_mode}}</option>

                                            </select>
                                        </td>
                                        <td>

                                            <input type="date" v-model="row.payment_date"
                                                class="form-control" readonly>

                                        </td>
                                        <td>

                                            <input type="text" v-model="row.description"
                                                class="form-control" readonly>

                                        </td>


                                    </tr>
                                </tbody>
                            </table>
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

            orderData: @json($order),

            order_no: '',
            invoice_number: '',
            delivered_date: '',
            customer_name: '',
            customer_id: '',
            remarks: '',

            product_rows: [],
            payment_rows: [],


            modelHeading: '',
            modelBtn: '',


        },
        mounted() {

            this.getLoggedUserInfo();
            this.loadSalesData();
        },
        computed: {
            grandTotal() {
                return this.product_rows.reduce((sum, row) => {
                    return sum + (Number(row.total) || 0);
                }, 0);
            }
        },
        methods: {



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



            loadSalesData() {
                const data = this.orderData;

                if (!data) return;

                // Purchase details
                this.order_no = data.order_no || '';
                // this.invoice_number = data.invoice_number || '';
                this.delivered_date = data.delivered_date ?
                    data.delivered_date.substring(0, 10) :
                    '';

                this.customer_id = data.customer_id || '';
                this.customer_name = data.customer?.customer_name || '';
                this.remarks = data.remarks || '';

                // Product details
                this.product_rows = (data.order_items || []).map(item => ({
                    product_id: item.product_id,
                    product_name: item.product?.product_name || 'h',
                    quantity: parseFloat(item.quantity) || 0,
                    price: parseFloat(item.price) || 0,
                    tax_id: item.tax_id || 0,
                    total: parseFloat(item.total) || (
                        (parseFloat(item.quantity) || 0) *
                        (parseFloat(item.price) || 0)
                    )
                }));

                // Payment details
                this.payment_rows = (data.payments || []).map(payment => ({
                    payment_id: payment.id,
                    paid_amount: parseFloat(payment.paid_amount) || 0,
                    payment_mode: payment.payment_mode || '',
                    payment_date: payment.payment_date ?
                        payment.payment_date.split(' ')[0] : '',
                    description: payment.description || '',

                }));

                console.log('Sales data:', data);
            },


        },


    });
</script>
@endsection