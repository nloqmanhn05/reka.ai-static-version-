<?php
$pageTitle = 'Engineering Projects & Experience — reka.ai';
$pageDescription = 'Battle-tested experience and real-world systems engineered across fintech, operations, and community scale.';
require __DIR__ . '/includes/header.php';
?>
        <main>
            <section class="section" id="experience">
                <div class="container">
                    <?php $breadcrumbs = [['label' => 'Experience']]; require __DIR__ . '/includes/breadcrumb.php'; ?>

                    <div class="section-header">
                        <h3 class="section-eyebrow"> Our Experience</h3>
                        <h2 class="section-title">Battle tested experience,<br /><em>proven outcomes</em></h2>
                        <p class="section-lede">Real-world systems engineered across financial technology,
                            operations, and community scale. Each one began as a hackathon
                            build or a personal project, driven by curiosity and a belief that
                            technology should solve problems people actually face.</p>
                    </div>

                    <div class="team-table-wrap card">
                        <table class="team-table">
                            <tbody>
                                <tr class="project-featured-row">
                                    <td colspan="3">
                                        <a href="https://nloqmanhn05.github.io/zoey/" class="project-card"
                                            target="_blank" rel="noopener noreferrer">
                                            <div class="project-thumb project-thumb-wide">
                                                <video src="assets/projects/zoey.mp4" autoplay loop muted playsinline
                                                    preload="metadata"></video>
                                                <div class="project-overlay">
                                                    <div class="project-title">Zoey AI</div>
                                                    <div class="project-desc">Your Elective Advisor Chatbot</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <a href="https://yesorno1.vercel.app/" class="project-card" target="_blank"
                                            rel="noopener noreferrer">
                                            <div class="project-thumb">
                                                <video src="assets/projects/yesorno.mp4" autoplay loop muted playsinline
                                                    preload="metadata"></video>
                                                <div class="project-overlay">
                                                    <div class="project-title">Yes Or No</div>
                                                    <div class="project-desc">A confession through coding</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="https://nloqmanhn05.github.io/flower/" class="project-card"
                                            target="_blank" rel="noopener noreferrer">
                                            <div class="project-thumb">
                                                <video src="assets/projects/flower.mp4" autoplay loop muted playsinline
                                                    preload="metadata"></video>
                                                <div class="project-overlay">
                                                    <div class="project-title">Flower</div>
                                                    <div class="project-desc">FLower Animation</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="https://github.com/nloqmanhn05/Fintech" class="project-card"
                                            target="_blank" rel="noopener noreferrer">
                                            <div class="project-thumb">
                                                <video src="assets/projects/fintech.mp4" autoplay loop muted playsinline
                                                    preload="metadata"></video>
                                                <div class="project-overlay">
                                                    <div class="project-title">Fintech</div>
                                                    <div class="project-desc">A smart POS system with integrating
                                                        AI(Akira)
                                                        that
                                                        help you to managed your business.</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
