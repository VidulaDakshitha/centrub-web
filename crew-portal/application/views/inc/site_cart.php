<div class="total-items pb-20 border-bottom mb-15">
    <div class="sub-total clear">
        <strong><?= count($this->cart->contents()) ?></strong>
        <span>items</span>
										<span class="pull-right total">
											<span>Cart Subtotal :</span>
											<strong>LKR <?= $this->cart->format_number($this->cart->total()) ?></strong>
										</span>
    </div>

</div>
<div class="cart-items clear mb-15">


    <?php foreach ($this->cart->contents() as $items): ?>
    <div class="cart-item ptb-20 border-bottom">
        <div class="cart-img pull-left">
            <a href="#">
                <img src="<?= UP.$items['image'] ?>" alt="">
            </a>
            <a href="<?= base_url() ?>cart/remove/?rowid=<?= $items['rowid'] ?>"><i class="fa fa-trash-o"></i></a>
        </div>
        <div class="cart-item-details clear">
            <a href="#"><?= $items['pro_ori_name']; ?></a>
            <span class="price">Unit Price: LKR <?= number_format($items['price'],2); ?></span>
            <span class="price">Total: LKR  <?= number_format($items['subtotal'], 2) ?></span>

            <div class="details-qty pull-left">
                <span>Qty : </span>
                <span><?= $items['qty']; ?></span>

            </div>

        </div>
    </div>
    <?php endforeach; ?>
</div>
<div class="organic-btn pt-20 text-center border-top">
    <a href="<?= base_url('Shopping-Cart') ?>">Go to Checkout</a>
</div>