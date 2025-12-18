<?php
// Navigation header for logged-in users
if (!isLoggedIn()) {
    redirect('auth/login.php');
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success" style="position: relative; z-index: 1030;">
    <div class="container">
        <a class="navbar-brand" href="<?php echo SITE_URL; ?>/dashboard.php">
            🌱 <?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>/dashboard.php">Dashboard</a>
                </li>
                
                <?php if (hasRole(['user', 'peer_coach', 'environmental_officer', 'admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/user/activities.php">My Activities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/user/analytics.php">Analytics</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/user/education.php">Education</a>
                    </li>
                    <?php if (hasRole('user')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/user/messages.php">Messages</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/pages/contact.php">Contact</a>
                    </li>
                <?php endif; ?>
                
                <?php if (hasRole('peer_coach')): ?>
                    <?php
                    // Get unread replies count for coaches
                    $db = new Database();
                    $conn = $db->getConnection();
                    $stmt = $conn->prepare("SELECT COUNT(*) as unread_replies FROM user_message_replies WHERE coach_id = ? AND is_read = 0");
                    $stmt->execute([$_SESSION['user_id']]);
                    $unreadCoachReplies = $stmt->fetch()['unread_replies'];
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/coach/my-users.php">
                            My Users
                            <?php if ($unreadCoachReplies > 0): ?>
                                <span class="badge bg-warning text-dark"><?php echo $unreadCoachReplies; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php if (hasRole('environmental_officer')): ?>
                    <?php
                    // Hide Officer Tools dropdown when on officer pages
                    $currentPage = basename($_SERVER['PHP_SELF']);
                    $currentDir = basename(dirname($_SERVER['PHP_SELF']));
                    $hideOfficerDropdown = ($currentDir === 'officer' && in_array($currentPage, ['content.php', 'emission-factors.php', 'analytics.php']));
                    ?>
                    <?php if (!$hideOfficerDropdown): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="officerDropdown" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                Officer Tools
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="officerDropdown">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/officer/content.php">Manage Content</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/officer/emission-factors.php">Emission Factors</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/officer/analytics.php">System Analytics</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Individual officer page links when dropdown is hidden -->
                        <?php if ($currentPage !== 'content.php'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>/officer/content.php">Manage Content</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($currentPage !== 'emission-factors.php'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>/officer/emission-factors.php">Emission Factors</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($currentPage !== 'analytics.php'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>/officer/analytics.php">System Analytics</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php if (hasRole('admin')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Admin Panel
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/users.php">Manage Users</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/coaches.php">Manage Coaches</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/role-requests.php">Role Requests</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/contact-messages.php">Contact Messages</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/settings.php">System Settings</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/analytics.php">Analytics</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            
                <li class="nav-item">
                    <a class="btn btn-sm btn-outline-light ms-2" href="<?php echo SITE_URL; ?>/user/profile.php">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="btn btn-sm btn-outline-light ms-2" href="<?php echo SITE_URL; ?>/auth/logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="<?php echo SITE_URL; ?>/assets/js/bootstrap-fix.js"></script>
