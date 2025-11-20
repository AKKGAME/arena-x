<x-app-layout>
    <div class="container main-content-area">
        
        <div class="balance-card">
            <h5 class="text-secondary mb-0">CURRENT BALANCE</h5>
            <div class="balance-amount">{{ number_format($balance, 0) }} <span style="font-size: 1.5rem;">Ks</span></div>
            <div class="text-secondary" style="font-size: 0.9rem;">
                <i class="bi bi-shield-check text-success me-1"></i> Secure Wallet
            </div>
        </div>

        @if(session('success'))
        @endif
        @if(session('error'))
        @endif
        @if($errors->any())
            <div class="alert alert-danger">Please check your inputs.</div>
        @endif

        <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-deposit-tab" data-bs-toggle="pill" data-bs-target="#pills-deposit" type="button">Deposit</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-withdraw-tab" data-bs-toggle="pill" data-bs-target="#pills-withdraw" type="button">Withdraw</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-history-tab" data-bs-toggle="pill" data-bs-target="#pills-history" type="button">History</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            
            <div class="tab-pane fade show active" id="pills-deposit">
                <div class="detail-card">
                    <h5 class="section-title mb-3">Top Up Wallet</h5>
                    
                    <form action="{{ route('wallet.deposit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label-gold">Amount (Ks)</label>
                            <input type="number" name="amount" class="form-input-dark" placeholder="Min: 1000" min="1000" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-gold">Payment Method</label>
                            <select name="payment_method" id="deposit_payment_method" class="form-input-dark" required>
                                @forelse($paymentMethods as $method)
                                    <option value="{{ $method->name }}" 
                                            data-account-no="{{ $method->account_number }}" 
                                            data-account-name="{{ $method->account_name }}" 
                                            data-qr-code="{{ $method->qr_code ? asset('storage/' . $method->qr_code) : '' }}">
                                        {{ $method->name }}
                                    </option>
                                @empty
                                    <option value="" disabled>No active payment methods found.</option>
                                @endforelse
                            </select>
                        </div>
                        
                        <div class="wallet-info-display mb-4" id="deposit-info-display">
                            <h6 class="text-warning mb-2"><i class="bi bi-info-circle me-2"></i>Transfer Details:</h6>
                            
                            <p class="text-secondary mb-1">Method: <b class="text-white" id="display-account-name"></b></p>
                            <p class="text-secondary mb-1">Account No: <b class="text-accent-gold" id="display-account-no"></b></p>

                            <div id="display-qr-code-section" class="text-center mt-3 pt-3 border-top border-secondary border-opacity-25" style="display:none;">
                                <p class="text-secondary mb-2" style="font-size: 0.9rem;">Scan QR Code:</p>
                                <img id="display-qr-code" src="" alt="QR Code" style="max-width: 150px; border-radius: 8px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-gold">Transaction ID (Last 4 Digits)</label>
                            <input type="text" name="transaction_id" class="form-input-dark" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-gold">Screenshot (Proof)</label>
                            <input type="file" name="receipt_image" class="form-input-dark" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn-action-primary mt-4">Submit Deposit Request</button>
                    </form>
                </div>
            </div>

            <div class="tab-pane fade" id="pills-withdraw">
                <div class="detail-card">
                    <h5 class="section-title mb-3">Cash Out</h5>
                    
                    <form action="{{ route('wallet.withdraw') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-gold">Amount (Ks)</label>
                            <input type="number" name="amount" class="form-input-dark" placeholder="Min: 1000" min="1000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-gold">Payment Method</label>
                            <select name="payment_method" class="form-input-dark" required>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->name }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-gold">Your Phone Number</label>
                            <input type="tel" name="phone_number" class="form-input-dark" placeholder="09xxxxxxxxx" required>
                        </div>
                        <button type="submit" class="btn-action-primary mt-4" style="background: linear-gradient(90deg, #FF4136, #c70000);">Request Withdraw</button>
                    </form>
                </div>
            </div>

            <div class="tab-pane fade" id="pills-history">
                <div class="d-flex flex-column gap-2">
                    @forelse($transactions as $txn)
                        <div class="transaction-item d-flex justify-content-between align-items-center {{ $txn->type == 'deposit' ? 'border-deposit' : 'border-withdraw' }}">
                            <div>
                                <h6 class="text-white mb-1 fw-bold text-uppercase">{{ $txn->type }}</h6>
                                <span class="text-secondary" style="font-size: 0.8rem;">{{ $txn->created_at->format('d M, h:i A') }} via {{ $txn->payment_method }}</span>
                            </div>
                            <div class="text-end">
                                <h6 class="fw-bold mb-1 {{ $txn->type == 'deposit' ? 'text-success' : 'text-danger' }}">
                                    {{ $txn->type == 'deposit' ? '+' : '-' }} {{ number_format($txn->amount) }} Ks
                                </h6>
                                <span class="badge badge-{{ $txn->status }}">{{ ucfirst($txn->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-5">
                            <i class="bi bi-clock-history fs-1 mb-3 d-block"></i>
                            No transactions yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>