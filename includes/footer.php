<footer class="bg-dark text-secondary mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Smart Training Institute</h6>
                <p class="small">Professional training in programming, cybersecurity, data analysis, and cloud computing. Based in Amman, Jordan.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="<?php echo $base ?? ''; ?>courses.php" class="text-secondary text-decoration-none">Courses</a></li>
                    <li class="mb-1"><a href="<?php echo $base ?? ''; ?>instructors.php" class="text-secondary text-decoration-none">Instructors</a></li>
                    <li class="mb-1"><a href="<?php echo $base ?? ''; ?>schedule.php" class="text-secondary text-decoration-none">Schedule</a></li>
                    <li class="mb-1"><a href="<?php echo $base ?? ''; ?>about.php" class="text-secondary text-decoration-none">About Us</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Follow Us</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://facebook.com" target="_blank" class="text-secondary text-decoration-none small">Facebook</a>
                    <span class="text-secondary">·</span>
                    <a href="https://twitter.com" target="_blank" class="text-secondary text-decoration-none small">Twitter</a>
                    <span class="text-secondary">·</span>
                    <a href="https://instagram.com" target="_blank" class="text-secondary text-decoration-none small">Instagram</a>
                    <span class="text-secondary">·</span>
                    <a href="https://linkedin.com" target="_blank" class="text-secondary text-decoration-none small">LinkedIn</a>
                </div>
                <p class="small mt-3 mb-0">
                    <span class="text-white">Email:</span> info@smarttraining.jo<br>
                    <span class="text-white">Phone:</span> +962 6 000 0000
                </p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">
            &copy; <?php echo date('Y'); ?> Smart Training Institute. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $base ?? ''; ?>assets/js/main.js"></script>
</body>
</html>