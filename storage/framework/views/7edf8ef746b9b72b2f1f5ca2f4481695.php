<?php $__env->startSection('title', 'Checkout - AzazeL Warehouse'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Checkout</em> Belanjaan Mu</h4>
                    </div>

                    <section class="checkout-section products-section" aria-label="Checkout">

                        <?php if($errors->any()): ?>
                            <div class="alert-custom alert-danger" role="alert">
                                <i class="fa fa-exclamation-circle me-2" aria-hidden="true"></i>
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="row g-4">

                            
                            <div class="col-lg-7">
                                <form action="<?php echo e(route('checkout.process')); ?>" method="POST" id="checkoutForm" novalidate>
                                    <?php echo csrf_field(); ?>

                                    
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-user me-2" aria-hidden="true"></i>Customer Information
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer_name">Full Name <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            id="customer_name" name="customer_name"
                                                            value="<?php echo e(old('customer_name')); ?>"
                                                            placeholder="Enter your full name" autocomplete="name" required>
                                                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer_email">Email <span
                                                                class="required">*</span></label>
                                                        <input type="email"
                                                            class="form-control <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            id="customer_email" name="customer_email"
                                                            value="<?php echo e(old('customer_email')); ?>"
                                                            placeholder="Enter your email" autocomplete="email" required>
                                                        <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="customer_phone">Phone <span
                                                                class="required">*</span></label>
                                                        <input type="tel"
                                                            class="form-control <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            id="customer_phone" name="customer_phone"
                                                            value="<?php echo e(old('customer_phone')); ?>"
                                                            placeholder="Enter your phone number" autocomplete="tel"
                                                            required>
                                                        <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>

                                    
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-truck me-2" aria-hidden="true"></i>Shipping Address
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="shipping_address">Address <span
                                                                class="required">*</span></label>
                                                        <textarea class="form-control <?php $__errorArgs = ['shipping_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="shipping_address"
                                                            name="shipping_address" rows="2" placeholder="Enter your address" autocomplete="street-address" required><?php echo e(old('shipping_address')); ?></textarea>
                                                        <?php $__errorArgs = ['shipping_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="shipping_city">City <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control <?php $__errorArgs = ['shipping_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            id="shipping_city" name="shipping_city"
                                                            value="<?php echo e(old('shipping_city')); ?>" placeholder="City" required>
                                                        <?php $__errorArgs = ['shipping_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="shipping_postal_code">Postal Code <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control <?php $__errorArgs = ['shipping_postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            id="shipping_postal_code" name="shipping_postal_code"
                                                            value="<?php echo e(old('shipping_postal_code')); ?>"
                                                            placeholder="Postal code" required>
                                                        <?php $__errorArgs = ['shipping_postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>

                                    
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-credit-card me-2" aria-hidden="true"></i>Payment Method
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="payment-methods" role="radiogroup"
                                                aria-label="Choose payment method">
                                                <div class="payment-method active">
                                                    <input type="radio" name="payment_method" id="bank_transfer"
                                                        value="bank_transfer" checked>
                                                    <label class="payment-label" for="bank_transfer">
                                                        <i class="fa fa-university" aria-hidden="true"></i>
                                                        <span>Bank Transfer</span>
                                                    </label>
                                                </div>
                                                <div class="payment-method">
                                                    <input type="radio" name="payment_method" id="credit_card"
                                                        value="credit_card">
                                                    <label class="payment-label" for="credit_card">
                                                        <i class="fa fa-credit-card" aria-hidden="true"></i>
                                                        <span>Credit Card</span>
                                                    </label>
                                                </div>
                                                <div class="payment-method">
                                                    <input type="radio" name="payment_method" id="e_wallet"
                                                        value="e_wallet">
                                                    <label class="payment-label" for="e_wallet">
                                                        <i class="fa fa-wallet" aria-hidden="true"></i>
                                                        <span>E-Wallet</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="text-danger mt-2" role="alert"><?php echo e($message); ?></p>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </fieldset>

                                    
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-sticky-note me-2" aria-hidden="true"></i>
                                            Order Notes <span style="font-weight:400;color:#666;">(Optional)</span>
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="form-group mb-0">
                                                <label for="notes" class="visually-hidden">Order notes</label>
                                                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any special notes?"><?php echo e(old('notes')); ?></textarea>
                                            </div>
                                        </div>
                                    </fieldset>

                                </form>
                            </div>

                            
                            <div class="col-lg-5">
                                <div class="order-summary">
                                    <h4 class="order-summary__title"><em>Order</em> Summary</h4>

                                    <?php
                                        $cart = session()->get('cart', []);
                                        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                                        $total = $subtotal;
                                    ?>

                                    <ul class="list-unstyled mb-0">
                                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="order-item">
                                                <span class="item-name"><?php echo e($item['name']); ?> &times;
                                                    <?php echo e($item['quantity']); ?></span>
                                                <span class="item-price">Rp.
                                                    <?php echo e(number_format($item['price'] * $item['quantity'], 0, ',', '.')); ?></span>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>

                                    <div class="order-summary__divider"></div>

                                    <div class="order-summary__row">
                                        <span>Subtotal</span>
                                        <span>Rp. <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                                    </div>
                                    <div class="order-summary__row order-summary__total">
                                        <span>TOTAL</span>
                                        <span>Rp. <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                                    </div>

                                    <button type="submit" form="checkoutForm" class="btn-place-order" id="submitBtn">
                                        <i class="fa fa-check-circle me-2" aria-hidden="true"></i>Place Order
                                    </button>

                                    <a href="<?php echo e(route('cart')); ?>" class="btn-continue">
                                        <i class="fa fa-arrow-left me-2" aria-hidden="true"></i> Back to Cart
                                    </a>

                                    
                                    <div class="cart-trust mt-4">
                                        <div class="cart-trust-item">
                                            <i class="fa fa-lock"></i>
                                            <span>Pembayaran Aman</span>
                                        </div>
                                        <div class="cart-trust-item">
                                            <i class="fa fa-truck"></i>
                                            <span>Pengiriman Kapan Saja</span>
                                        </div>
                                        <div class="cart-trust-item">
                                            <i class="fa fa-headset"></i>
                                            <span>24/7 Support</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Payment method selection only — submit guard ada di frontend.js
                const paymentMethods = document.querySelectorAll('.payment-method');
                paymentMethods.forEach(m => {
                    m.addEventListener('click', function() {
                        paymentMethods.forEach(x => x.classList.remove('active'));
                        this.classList.add('active');
                        const r = this.querySelector('input[type="radio"]');
                        if (r) r.checked = true;
                    });
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/checkout.blade.php ENDPATH**/ ?>