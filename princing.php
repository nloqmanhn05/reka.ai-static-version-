<?php
$pageTitle = 'Pricing & Services — reka.ai';
$pageDescription = 'Pricing and services for custom autonomous AI agent systems by reka.ai.';
$pricingNavLabel = 'Services';
require __DIR__ . '/includes/header.php';
?>
        <main>
            <section class="section" id="services">
                <div class="container">
                    <div class="back-home-row">
                        <a href="index.php" class="back-home-btn">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 10H5" />
                                <path d="M10 15l-5-5 5-5" />
                            </svg>
                            <span>Back home</span>
                        </a>
                    </div>

                    <div class="section-header">
                        <h3 class="section-eyebrow">Pricing and Services</h3>
                        <h2 class="section-title">Autonomous workflows tailored for <em>operational scale</em></h2>
                        <p class="section-lede">Turn your most time-consuming manual processes into reliable 24/7
                            background agents.</p>
                    </div>

                    <div class="services-table-wrap card">
                        <table class="services-table">
                            <thead>
                                <tr>
                                    <th>
                                        <h4>Starter</h4>
                                        <div class="plan-price">RM 800 <span>/ project</span></div>
                                    </th>
                                    <th>
                                        <h4>Plus</h4>
                                        <div class="plan-price">RM 1,500 <span>/ one-time</span></div>
                                    </th>
                                    <th>
                                        <h4>Premium</h4>
                                        <div class="plan-price">RM 4,500 <span>+ RM 600/mo</span></div>
                                    </th>
                                    <th>
                                        <h4>Custom</h4>
                                        <div class="plan-price">From RM 9,500 <span>+ RM 1,200/mo</span></div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-row-desc">
                                    <td>
                                        <p>Fast, on-demand custom scripts, bug fixes, landing pages, or small feature
                                            builds tailored to your request.</p>
                                    </td>
                                    <td>
                                        <p>A production-ready AI agent for Customer Support (24/7 WhatsApp/Web), Invoice
                                            &amp; Document Extraction, or Sales Follow-up.</p>
                                    </td>
                                    <td>
                                        <p>A ready-to-deploy AI solution designed to automate everyday business tasks,
                                            answer company-specific questions and improve operational efficiency.</p>
                                    </td>
                                    <td>
                                        <p>Multi-agent workflows custom-engineered around your proprietary rules,
                                            internal databases, and APIs.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <ul class="plan-list">
                                            <li>Custom web pages, scripts &amp; automation helpers</li>
                                            <li>API integrations, form handlers &amp; UI fixes</li>
                                            <li>Clean, documented source code delivered fast</li>
                                            <li>Direct 1-on-1 revision until it works as needed</li>
                                        </ul>
                                    </td>
                                    <td>
                                        <ul class="plan-list">
                                            <li>1 dedicated agent (Support, Invoice, or Sales)</li>
                                            <li>Claude, Gemini &amp; GPT routing per task</li>
                                            <li>WhatsApp, Email, CRM, or Sheet integration</li>
                                            <li>Monthly tuning, monitoring &amp; performance report</li>
                                        </ul>
                                    </td>
                                    <td>
                                        <ul class="plan-list">
                                            <li>AI trained on selected company documents and SOPs.</li>
                                            <li>One personalized AI agent for a specific business function.</li>
                                            <li>Automate up to 2 selected business workflows.</li>
                                            <li>Connect one platform such as WhatsApp, CRM or internal database.</li>
                                        </ul>
                                    </td>
                                    <td>
                                        <ul class="plan-list">
                                            <li>Multi-step autonomous agent orchestration</li>
                                            <li>Custom ERP, SQL &amp; internal API tool calls</li>
                                            <li>Connect company documents, SOPs, databases and internal knowledge for
                                                accurate, context-aware responses.</li>
                                            <li>Personalized AI Memory</li>
                                        </ul>
                                    </td>
                                </tr>
                                <tr class="table-row-action">
                                    <td>
                                        <a href="contact.php" class="btn btn-ghost"><span>Get Starter</span></a>
                                    </td>
                                    <td>
                                        <a href="contact.php" class="btn btn-ghost"><span>Get Plus</span></a>
                                    </td>
                                    <td>
                                        <a href="contact.php" class="btn btn-ghost"><span>Get Premium</span></a>
                                    </td>
                                    <td>
                                        <a href="contact.php" class="btn btn-ghost"><span>Get Custom</span></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="guarantee-strip">
                        <a href="assets/pdf/pricing.pdf" download="reka-ai-pricing.pdf"
                            class="btn btn-solid guarantee-download-btn">
                            <span>Download Catalog</span>
                        </a>
                    </div>
                </div>
            </section>
        </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
