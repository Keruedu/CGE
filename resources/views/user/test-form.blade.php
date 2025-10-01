<!DOCTYPE html>
<html>
<head>
	<title>Function</title>
</head>
<body>
	{{-- Contact --}}
	<h3>Liên hệ</h3>
	<div style="background: #000;color: #09ff09;padding: 5px 0;margin-top: 10px;">
		<code>
			<ul>
				<li>Thêm: [GET] {{asset('/')}}save-contact?fullname={fullname}&email={email}&phone={phone}&content={content}</li>
			</ul>
		</code>
	</div>
	{{-- Add Product Single --}}
	<h3>Thêm sản phẩm (Cookie / User)</h3>
	<div style="background: #000;color: #09ff09;padding: 5px 0;margin-top: 10px;">
		<code>
			<ul>
				<li>Thêm: [GET] {{asset('/')}}add-to-cart?id={id}&id_variant={id}&amount={amount}</li>
				<li>Sửa: [GET] {{asset('/')}}edit-product-cart?id={id}&id_variant={id}&amount={amount}</li>
				<li>Xóa: [GET] {{asset('/')}}delete-product-cart?id={id}&id_variant={id}</li>
				<li>Xóa giỏ hàng: [GET] {{asset('/')}}delete-all-product-cart</li>
				<li>Giỏ hàng: [GET] {{asset('/')}}cart</li>
				<li>Đặt hàng: [GET] {{asset('/')}}order-cart?fullname={fullname}&phone={phone}&address={address}&email={email}& note={note}</li>
			</ul>
		</code>
	</div>
	{{isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null}}
	{{isset($config_key['logo']['photo']) ? $config_key['logo']['photo'] : null}}
</body>
</html>