<?php
require_once 'config/database.php';
require_once 'auth/auth.php';
require_once 'classes/Product.php';
require_once 'classes/Page.php';

// Initialize Auth
$auth = new Auth();

// Initialize Page class
$page = new Page();
$page->setTitle('XEDIC Camera');
$page->setDescription('Camera Chuyên Nghiệp Cho Creators');

// Get featured products
$productModel = new Product();
$featuredProducts = $productModel->getFeaturedProducts(3);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page->getTitle(); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <!-- Custom CSS -->
   
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="hero-badge">Mới Ra Mắt</span>
                    <h1 class="hero-title">Camera Chuyên Nghiệp Cho Creators</h1>
                    <p class="hero-subtitle">
                        Camera Chuyên Nghiệp Cho Creators
                    </p>
                    <a href="products.php" class="cta-button">Khám Phá Ngay</a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image">
                        <img src="https://nofilmschool.com/media-library/why-is-the-fujifilm-x100vi-struggling-to-stay-in-stock.jpg?id=51951232&width=1245&height=700&quality=90&coordinates=40%2C0%2C40%2C0" 
                             alt="Camera chuyên nghiệp" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Sản Phẩm Nổi Bật</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="product-card" onclick="viewProduct('fujifilm-xt30')">
                        <div class="product-image">
                            <span class="product-badge">Mới</span>
                            <img src="https://www.shopmoment.com/_next/image?url=https%3A%2F%2Fcdn.sanity.io%2Fimages%2Fsoj3d0g3%2Fproduction%2F596014d2e8bd20d21c596bded057aa60573607ac-3280x3280.jpg%3Fw%3D1440%26h%3D1440%26fit%3Dcrop%26auto%3Dformat%26dpr%3D2&w=3840&q=75" 
                                 alt="Camera Fujifilm X-T30">
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Camera Fujifilm XT-30</h3>
                            <p class="product-description">
                                Máy ảnh kỹ thuật số nhỏ gọn được thiết kế cho thế hệ sáng tạo mới với khả năng chụp ảnh và quay video chất lượng cao.
                            </p>
                            <div class="product-price">25,500,000 VNĐ</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="product-card" onclick="viewProduct('zv-e10-ii')">
                        <div class="product-image">
                            <span class="product-badge">#1 Bán Chạy</span>
                            <img src="https://www.shopmoment.com/_next/image?url=https%3A%2F%2Fcdn.sanity.io%2Fimages%2Fsoj3d0g3%2Fproduction%2F0eaf1c78505d4316421a7eb40d23db2bb328e2ed-3280x3280.jpg%3Fw%3D1440%26h%3D1440%26fit%3Dcrop%26auto%3Dformat%26dpr%3D2&w=3840&q=75" 
                                 alt="Ống kính di động">
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">ZV-E10 II Vlog Camera</h3>
                            <p class="product-description">
                                Được đánh giá là ống kính di động hàng đầu trong 10 năm liên tiếp. Tìm ống kính phù hợp với bạn ngay hôm nay.
                            </p>
                            <div class="product-price">8,900,000 VNĐ</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="product-card" onclick="viewProduct('gr-iiix')">
                        <div class="product-image">
                            <span class="product-badge">Đa Năng</span>
                            <img src="https://www.shopmoment.com/_next/image?url=https%3A%2F%2Fcdn.sanity.io%2Fimages%2Fsoj3d0g3%2Fproduction%2F00cccf25d9e431de14afc34e95f626fc81f9d471-3280x3280.jpg%3Fw%3D1440%26h%3D1440%26fit%3Dcrop%26auto%3Dformat%26dpr%3D2&w=3840&q=75" 
                                 alt="Túi máy ảnh">
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">GR IIIx HDF Digital Camera</h3>
                            <p class="product-description">
                                Balo, túi tote, túi đeo chéo và phụ kiện tổ chức được thiết kế để đi khắp mọi nơi và làm mọi việc.
                            </p>
                            <div class="product-price">15,200,000 VNĐ</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="products.php" class="view-more-btn">Xem Thêm Sản Phẩm</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Cam Kết Của Chúng Tôi</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h3 class="feature-title">Tư Vấn Chuyên Nghiệp</h3>
                        <p class="feature-description">
                            Đội ngũ chuyên gia với hơn 10 năm kinh nghiệm sẽ tư vấn giúp bạn chọn lựa thiết bị phù hợp nhất.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h3 class="feature-title">Bảo Hành & Sửa Chữa</h3>
                        <p class="feature-description">
                            Dịch vụ bảo hành chính hãng và sửa chữa chuyên nghiệp với linh kiện chính hãng 100%.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h3 class="feature-title">Giao Hàng Nhanh</h3>
                        <p class="feature-description">
                            Giao hàng miễn phí trong nội thành và giao hàng nhanh toàn quốc với đóng gói cẩn thận.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h3 class="feature-title">Chất Lượng Đảm Bảo</h3>
                        <p class="feature-description">
                            Tất cả sản phẩm đều là hàng chính hãng với chứng nhận chất lượng và nguồn gốc rõ ràng.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Về Cửa Hàng XEDIC</h2>
            <div class="about-content">
                <p data-aos="fade-up" data-aos-delay="100">
                    XEDIC được thành lập với sứ mệnh mang đến những thiết bị photography và videography chất lượng cao nhất 
                    cho cộng đồng creator Việt Nam. Chúng tôi tin rằng mỗi người đều có một câu chuyện đáng kể, 
                    và công nghệ phù hợp sẽ giúp bạn kể câu chuyện đó một cách hoàn hảo nhất.
                </p>
                <p data-aos="fade-up" data-aos-delay="200">
                    Với hơn 10 năm kinh nghiệm trong lĩnh vực này, XEDIC đã trở thành địa chỉ tin cậy của hàng nghìn 
                    photographer, videographer và content creator trên khắp Việt Nam.
                </p>
                <p data-aos="fade-up" data-aos-delay="300">
                    Chúng tôi không chỉ bán sản phẩm, mà còn xây dựng một cộng đồng sáng tạo, 
                    nơi mọi người có thể học hỏi, chia sẻ và cùng nhau phát triển.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Liên Hệ Với Chúng Tôi</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                    <form class="contact-form" id="contactForm" action="contact.php" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="name" placeholder="Họ và tên" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <input type="tel" name="phone" placeholder="Số điện thoại">
                        <select name="service" required>
                            <option value="">Chọn dịch vụ quan tâm</option>
                            <option value="camera">Mua Camera</option>
                            <option value="lens">Mua Ống Kính</option>
                            <option value="accessories">Phụ Kiện</option>
                            <option value="repair">Sửa Chữa</option>
                            <option value="consultation">Tư Vấn</option>
                            <option value="education">Đào tạo chuyên sâu</option>
                        </select>
                        <textarea name="message" rows="5" placeholder="Tin nhắn của bạn" required></textarea>
                        <button type="submit" class="submit-btn">Gửi Tin Nhắn</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
<?php include 'includes/footer.php'; ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Product navigation function
        function viewProduct(productId) {
            window.location.href = `product-detail.php?id=${productId}`;
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Add scroll-triggered navbar background
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(245, 241, 232, 0.98)';
                header.style.boxShadow = '0 2px 30px rgba(139, 115, 85, 0.15)';
            } else {
                header.style.background = 'rgba(245, 241, 232, 0.95)';
                header.style.boxShadow = '0 2px 20px rgba(139, 115, 85, 0.1)';
            }
        });

        // Active navigation link on scroll
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const scrollY = window.pageYOffset;

            sections.forEach(section => {
                const sectionHeight = section.offsetHeight;
                const sectionTop = section.offsetTop - 100;
                const sectionId = section.getAttribute('id');
                const navLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);

                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    if (navLink) {
                        navLink.classList.add('active');
                    }
                }
            });
        });

        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success message
            const formData = new FormData(this);
            
            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.', 'success');
                    this.reset();
                } else {
                    showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
                }
            })
            .catch(error => {
                showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            });
        });

        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
            notification.style.cssText = `
                top: 100px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                animation: slideInRight 0.3s ease;
            `;
            notification.innerHTML = `
                <strong>${type === 'success' ? '✓' : '✗'}</strong> ${message}
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>