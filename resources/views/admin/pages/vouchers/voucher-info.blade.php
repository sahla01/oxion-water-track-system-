@extends('admin.layout.base')
@section('main-content')
<div id="app">
    <div class="page-wrapper">
        <div class="content">
            <a href="{{ route('vouchers.index') }}" class="btn btn-outline-primary mb-3">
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


                        <div class="row border-bottom mb-4 pb-4">



                            <div class="col-md-4 mb-3">
                                <label class="form-label">Voucher Date *</label>
                                <input type="date" v-model="voucher_date"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Voucher Type</label>
                                <input type="text"
                                    :value="voucher_type"
                                    class="form-control"
                                    readonly>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Description </label>
                                <textarea v-model="remarks" class="form-control" readonly
                                    rows="1"></textarea>
                            </div>

                        </div>


                        <!-- Debit Section -->
                        <!-- Debit Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">Dr (Debit)</h5>

                                <div class="table-responsive">
                                    <table class="table align-middle w-100">
                                        <thead>
                                            <tr>
                                                <th style="width: 45%">Account</th>
                                                <th style="width: 20%">Amount</th>
                                                <th style="width: 35%">Remarks</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="(row, index) in debitRows" :key="index">
                                                <td>
                                                    <input type="text"
                                                        :value="row.account?.name || 'N/A'"
                                                        class="form-control"
                                                        readonly>
                                                </td>

                                                <td>
                                                    <input type="text"
                                                        :value="Number(row.debit).toFixed(2)"
                                                        class="form-control"
                                                        readonly>
                                                </td>

                                                <td>
                                                    <input type="text"
                                                        :value="row.remarks || ''"
                                                        class="form-control"
                                                        readonly>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Section -->
                        <!-- Credit Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">Cr (Credit)</h5>

                                <div class="table-responsive">
                                    <table class="table align-middle w-100">
                                        <thead>
                                            <tr>
                                                <th style="width: 45%">Account</th>
                                                <th style="width: 20%">Amount</th>
                                                <th style="width: 35%">Remarks</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="(row, index) in creditRows" :key="index">
                                                <td>
                                                    <input type="text"
                                                        :value="row.account?.name || 'N/A'"
                                                        class="form-control"
                                                        readonly>
                                                </td>

                                                <td>
                                                    <input type="text"
                                                        :value="Number(row.credit).toFixed(2)"
                                                        class="form-control"
                                                        readonly>
                                                </td>

                                                <td>
                                                    <input type="text"
                                                        :value="row.remarks || ''"
                                                        class="form-control"
                                                        readonly>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Difference -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-4 border-top pt-3">
                                    <strong>Difference:</strong>
                                    <strong>@{{ Math.abs(totalDebit - totalCredit).toFixed(2) }}</strong>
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

            voucherData: @json($voucher),

            voucher_no: '',
            invoice_number: '',
            voucher_date: '',
            voucher_type: '',

            creditRows: [],
            debitRows: [],

            remarks: '',



            modelHeading: '',
            modelBtn: '',


        },
        mounted() {

            this.getLoggedUserInfo();
            this.loadPurchaseData();
        },
        computed: {

            totalDebit() {
                return this.debitRows.reduce(
                    (sum, row) => sum + Number(row.debit || 0), 0
                );
            },

            totalCredit() {
                return this.creditRows.reduce(
                    (sum, row) => sum + Number(row.credit || 0), 0
                );
            },

            difference() {
                return Math.abs(this.totalDebit - this.totalCredit);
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



            loadPurchaseData() {
                const data = this.voucherData;

                if (!data) return;

                // Purchase details
                this.voucher_no = data.voucher_no || '';
                this.voucher_type = data.voucher_type || '';
                this.voucher_date = data.voucher_date ?
                    data.voucher_date.substring(0, 10) :
                    '';
                this.remarks = data.narration || '';

                this.debitRows = (data.entries || []).filter(entry =>
                    Number(entry.debit) > 0
                );

                // Separate Credit entries
                this.creditRows = (data.entries || []).filter(entry =>
                    Number(entry.credit) > 0
                );


            },


        },


    });
</script>
@endsection