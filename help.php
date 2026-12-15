<?php require __DIR__ . '/config.php'; requireAuth(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>คู่มือการใช้งาน - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <link rel="stylesheet" href="assets/help.css?v=<?= APP_VERSION ?>.layout2">
</head>
<body class="nl-redesign nl-help">

<?php $navActive = 'help'; $navIcon = 'bi-stars'; $navTitle = 'Numa Log'; require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-help-main py-3 py-lg-4" id="help-top">
    <header class="nl-help-intro">
        <div class="nl-help-intro-copy">
            <h1 class="nl-heading mb-2">คู่มือการใช้งาน</h1>
            <p>ค้นหาวิธีบันทึกรายการซื้อ ตรวจสอบยอดใช้จ่าย และจัดการข้อมูลไอดอลใน Numa Log</p>
        </div>
        <div class="nl-help-search" role="search" hidden>
            <label for="help-search">ค้นหาในคู่มือ</label>
            <div class="nl-help-input">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input class="form-control" id="help-search" type="search" placeholder="ลองค้นหา “พรีเซ็ต”, “งบประมาณ” หรือ “Excel”" autocomplete="off" aria-controls="help-results">
            </div>
        </div>
        <section id="help-results" class="nl-help-results" aria-labelledby="help-results-title" hidden>
            <h2 class="h6 mb-2" id="help-results-title">ผลการค้นหา</h2>
            <p id="help-result-status" class="visually-hidden" role="status"></p>
            <p class="mb-0" id="help-empty" hidden>ไม่พบหัวข้อที่ตรงกัน ลองใช้คำที่สั้นลงหรือเปลี่ยนคำค้น</p>
            <ul class="list-unstyled mb-0" id="help-result-list"></ul>
        </section>
    </header>

    <nav class="nl-help-shortcuts" aria-label="สารบัญ">
        <a href="#itemAdd"><i class="bi bi-plus-circle" aria-hidden="true"></i><span>เพิ่มรายการซื้อ</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <a href="#budgetManage"><i class="bi bi-piggy-bank" aria-hidden="true"></i><span>ตั้งงบประมาณ</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <a href="#faq"><i class="bi bi-chat-dots" aria-hidden="true"></i><span>คำถามที่พบบ่อย</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </nav>

    <div class="nl-help-layout">
        <aside class="nl-help-sidebar">
            <details class="nl-help-toc" id="help-toc">
                <summary>ดูหัวข้อทั้งหมด</summary>
                <nav aria-label="สารบัญ">
                    <a href="#getting-started"><i class="bi bi-rocket-takeoff"></i> เริ่มต้นใช้งาน</a>
                    <a href="#items"><i class="bi bi-list-ul"></i> จัดการรายการ</a>
                    <a href="#reports"><i class="bi bi-bar-chart-line"></i> รายงาน</a>
                    <a href="#budget"><i class="bi bi-piggy-bank"></i> งบประมาณ</a>
                    <a href="#events"><i class="bi bi-calendar-event"></i> จัดการอีเวนต์</a>
                    <a href="#idols"><i class="bi bi-people"></i> จัดการไอดอล</a>
                    <a href="#types"><i class="bi bi-tags"></i> จัดการประเภท</a>
                    <a href="#users"><i class="bi bi-person-gear"></i> จัดการผู้ใช้</a>
                    <a href="#backup"><i class="bi bi-database"></i> สำรอง/กู้คืน</a>
                    <a href="#import"><i class="bi bi-file-earmark-excel"></i> นำเข้า Excel</a>
                    <a href="#roles"><i class="bi bi-shield-lock"></i> สิทธิ์การใช้งาน</a>
                    <a href="#faq"><i class="bi bi-chat-dots"></i> FAQ</a>
                </nav>
            </details>
        </aside>

        <div class="nl-help-articles">
            <!-- Getting Started -->
            <section class="card nl-help-article" id="getting-started" tabindex="-1">
                <div class="card-body">
                    <h2 class="mb-3"><i class="bi bi-rocket-takeoff text-primary"></i> เริ่มต้นใช้งาน</h2>
                    <p>เมนูหลักแบ่งเป็น <strong>ใช้งานประจำ</strong>, <strong>รายงานและงบประมาณ</strong>, <strong>จัดการข้อมูล</strong> และ <strong>ดูแลระบบ</strong> บนมือถือใช้เมนูด้านล่างและเปิด <strong>เพิ่มเติม</strong> สำหรับเมนูอื่น ผู้ดูแลเข้าถึงแท็บสำรองและกู้คืนข้อมูลได้จากหน้า <strong>ตั้งค่า</strong></p>
                    <p>Numa Log ช่วยให้คุณบันทึกรายการซื้อสินค้าไอดอล วิเคราะห์ยอดใช้จ่าย และจัดการข้อมูลไอดอลอย่างเป็นระบบ</p>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">1</span>
                        <div>
                            <strong>เข้าสู่ระบบ</strong><br>
                            <span class="text-muted">ใช้ Username: <code>admin</code> / Password: <code>admin</code> แล้วเปลี่ยนรหัสผ่านทันที &mdash; หลังล็อกอินจะถูกนำไปที่ <strong>Dashboard</strong> โดยอัตโนมัติ</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">2</span>
                        <div>
                            <strong>ตั้งค่าข้อมูลไอดอล</strong><br>
                            <span class="text-muted">ไปที่หน้า <strong>Idols</strong> เพื่อเพิ่มค่าย กลุ่ม และสมาชิก</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">3</span>
                        <div>
                            <strong>ตั้งค่าประเภทสินค้า</strong><br>
                            <span class="text-muted">ไปที่หน้า <strong>Types</strong> เพื่อเพิ่มประเภทสินค้า เช่น Photocard, T-Shirt</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">4</span>
                        <div>
                            <strong>เริ่มบันทึกรายการ</strong><br>
                            <span class="text-muted">ไปที่หน้า <strong>Items</strong> แล้วกดปุ่ม <strong>Add Item</strong> เพื่อเริ่มบันทึกข้อมูลการซื้อ</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="step-number">5</span>
                        <div>
                            <strong>ดูรายงาน</strong><br>
                            <span class="text-muted">ไปที่หน้า <strong>Report</strong> เพื่อดูสรุปยอดใช้จ่ายใน 14 มุมมอง</span>
                        </div>
                    </div>
                    <div class="tip-box mt-3">
                        <i class="bi bi-translate"></i> <strong>ภาษา:</strong> เลือก <strong>TH / EN</strong> ในแถบข้างบนคอม หรือในเมนู <strong>เพิ่มเติม</strong> บนมือถือ
                    </div>
                </div>
            </section>

            <!-- Items Management -->
            <section class="card nl-help-article" id="items" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-purple"><i class="bi bi-list-ul"></i></div>
                        <h2 class="mb-0">จัดการรายการสินค้า</h2>
                    </div>
                    <p class="text-muted">หน้าหลัก (<strong>Items</strong>) สำหรับบันทึกข้อมูลการซื้อสินค้าทั้งหมด</p>

                    <p class="nl-help-note">บนมือถือ ใช้เมนูด้านล่างเพื่อสลับหน้า เปิด <strong>เพิ่มเติม</strong> เพื่อไปยังงบประมาณ ภาษา และบัญชี ในหน้ารายการซื้อ แตะชื่อการ์ดเพื่อดูรายละเอียด หรือแตะ <strong>เพิ่มรายการ</strong> เพื่อเปิดฟอร์มเต็มจอ</p>

                    <div class="accordion" id="accItems">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#itemAdd" aria-expanded="true" aria-controls="itemAdd">
                                    <i class="bi bi-plus-circle me-2"></i> เพิ่มรายการใหม่
                                </button>
                            </h3>
                            <div id="itemAdd" class="accordion-collapse collapse show" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <ol>
                                        <li>กด <span class="shortcut-key">เพิ่มรายการ</span> ที่ด้านบนของหน้ารายการซื้อบนคอม หรือเหนือแถบเมนูล่างบนมือถือ เริ่มเพิ่มจากหน้าภาพรวมได้เช่นกัน</li>
                                        <li>กรอกข้อมูลในฟอร์ม:
                                            <table class="table table-sm help-table mt-2 mb-2">
                                                <tr><th style="width:140px">Order Date</th><td>วันที่สั่งซื้อ</td></tr>
                                                <tr><th>Event Date</th><td>วันที่งาน/อีเวนต์ (ถ้ามี)</td></tr>
                                                <tr><th>Event</th><td>เลือกอีเวนต์ที่ตั้งชื่อไว้แบบค้นหาได้ &mdash; เลือกแล้วเติม Event Date ให้อัตโนมัติ (ดูหัวข้อ <a href="#events">จัดการอีเวนต์</a>)</td></tr>
                                                <tr><th>Title</th><td>ชื่อสินค้า</td></tr>
                                                <tr><th>Idol</th><td>ชื่อไอดอล/กลุ่ม &mdash; พิมพ์เพื่อค้นหาจาก dropdown</td></tr>
                                                <tr><th>Type</th><td>ประเภทสินค้า &mdash; พิมพ์เพื่อค้นหาจาก dropdown</td></tr>
                                                <tr><th>Price per Qty</th><td>ราคาต่อชิ้น</td></tr>
                                                <tr><th>Qty</th><td>จำนวน</td></tr>
                                            </table>
                                        </li>
                                        <li>กดปุ่ม <strong>Save</strong></li>
                                    </ol>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>Tip:</strong> ช่อง Idol และ Type เป็น searchable dropdown สามารถพิมพ์ชื่อเพื่อค้นหาได้ หรือพิมพ์ชื่อใหม่ได้เลยโดยไม่ต้องเพิ่มในหน้า Idols/Types ก่อน
                                    </div>
                                    <div class="tip-box mt-2" style="background:#fff7ed;border-left:3px solid #f59e0b">
                                        <i class="bi bi-info-circle"></i> <strong>v1.5:</strong> ถ้าชื่อ Idol ที่พิมพ์ตรงกับสมาชิกหลายคน (เช่น "Yuna" ใน ITZY และ AKB48) ฟอร์มจะขึ้นรายการ candidate ใต้ช่อง Idol ให้เลือกว่าหมายถึงคนไหน เมื่อเลือกแล้วระบบจะ save ให้อัตโนมัติ
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemEdit" aria-expanded="false" aria-controls="itemEdit">
                                    <i class="bi bi-pencil me-2"></i> แก้ไข / Clone / ลบ
                                </button>
                            </h3>
                            <div id="itemEdit" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <table class="table table-sm help-table">
                                        <tr>
                                            <th style="width:100px"><i class="bi bi-pencil-square text-primary"></i> แก้ไข</th>
                                            <td>กดไอคอนดินสอที่แถวรายการ แก้ข้อมูลแล้วกด Save</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-copy text-success"></i> Clone</th>
                                            <td>กดไอคอน copy เพื่อทำซ้ำรายการ ระบบจะสร้างรายการใหม่ที่มีข้อมูลเหมือนเดิม รวมถึงอีเวนต์ที่ผูกไว้ พร้อมเปิดฟอร์มให้แก้ไขก่อน Save &mdash; ถ้ามีตัวกรองวันที่ "From" อยู่ วันที่สั่ง/วันที่งานของรายการใหม่จะถูกเติมให้อัตโนมัติตามฟิลด์ที่เลือกใน "Filter by"</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-trash text-danger"></i> ลบ</th>
                                            <td>กดไอคอนถังขยะ แล้วยืนยันการลบ</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemBulk" aria-expanded="false" aria-controls="itemBulk">
                                    <i class="bi bi-check2-square me-2"></i> การทำงานแบบกลุ่ม (Bulk)
                                </button>
                            </h3>
                            <div id="itemBulk" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <p>ติ๊ก checkbox ที่แถวรายการ (หรือติ๊กที่หัวตารางเพื่อเลือกทั้งหน้า) แถบเครื่องมือแบบกลุ่มจะปรากฏเหนือตาราง:</p>
                                    <table class="table table-sm help-table">
                                        <tr>
                                            <th style="width:150px"><i class="bi bi-link-45deg text-primary"></i> ผูกกับอีเวนต์</th>
                                            <td>ผูกรายการที่เลือกทั้งหมดเข้ากับอีเวนต์เดียว (ดู <a href="#events">จัดการอีเวนต์</a>)</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-x-circle text-danger"></i> ยกเลิกการผูก</th>
                                            <td>ล้างการผูกอีเวนต์ของรายการที่เลือกทั้งหมด โดยยังเก็บ Event Date ของแต่ละรายการไว้</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-tags text-primary"></i> เปลี่ยนประเภท</th>
                                            <td>ตั้งประเภทเดียวกันให้รายการที่เลือกทั้งหมด &mdash; เหมาะกับการแก้รายการที่ใส่ประเภทผิดหลายรายการในครั้งเดียว</td>
                                        </tr>
                                    </table>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>เคล็ดลับ:</strong> ช่องเปลี่ยนประเภทเป็นดรอปดาวน์ค้นหาได้เหมือนในฟอร์มเพิ่มรายการ จะเลือกประเภทที่มีอยู่หรือพิมพ์ชื่อใหม่ก็ได้
                                    </div>
                                    <div class="tip-box mt-2" style="background:#fff7ed;border-left:3px solid #f59e0b">
                                        <i class="bi bi-info-circle"></i> ถ้าเปลี่ยนไปเป็นประเภทที่ตั้งค่า <strong>ไม่นับในรายงาน</strong> (ดู <a href="#types">จัดการประเภท</a>) รายการเหล่านั้นจะหายจากตารางทันที ระบบจะแจ้งให้ทราบและถามว่าต้องการเปิด <strong>รวมประเภทที่ยกเว้น</strong> หรือไม่ เพื่อไม่ให้เข้าใจผิดว่าบันทึกไม่สำเร็จ
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemFilter" aria-expanded="false" aria-controls="itemFilter">
                                    <i class="bi bi-funnel me-2"></i> กรอง ค้นหา และเรียงลำดับ
                                </button>
                            </h3>
                            <div id="itemFilter" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <h6>ตัวกรอง</h6>
                                    <p>บนมือถือ แตะ <strong>ตัวกรอง</strong> เลือกเงื่อนไข แล้วแตะ <strong>ใช้ตัวกรอง</strong> แตะเครื่องหมาย × บนป้ายเพื่อลบเงื่อนไขนั้น</p>
                                    <table class="table table-sm help-table mb-3">
                                        <tr><th style="width:120px">Idol</th><td>กรองเฉพาะไอดอล/กลุ่มที่เลือก (เลือกได้หลายค่า)</td></tr>
                                        <tr><th>Type</th><td>กรองเฉพาะประเภทสินค้าที่เลือก (เลือกได้หลายค่า)</td></tr>
                                        <tr><th>Event</th><td>กรองเฉพาะอีเวนต์ที่เลือก (เลือกได้หลายค่า)</td></tr>
                                        <tr><th>Filter by</th><td>เลือกว่าช่วงวันที่ด้านล่างจะกรองตาม <strong>วันที่สั่ง</strong> หรือ <strong>วันที่งาน</strong></td></tr>
                                        <tr><th>From / To</th><td>กรองตามช่วงวันที่ (ตามฟิลด์ที่เลือกใน "Filter by")</td></tr>
                                        <tr><th>Search</th><td>ค้นหาจากชื่อสินค้า (Title)</td></tr>
                                    </table>
                                    <h6>คลิกในตารางเพื่อกรองอย่างรวดเร็ว</h6>
                                    <p>ในตารางรายการ คลิกที่ <strong>วันที่สั่ง</strong> หรือ <strong>วันที่งาน</strong> ของแถวใดก็ได้ เพื่อตั้งตัวกรอง "From" เป็นวันที่นั้นทันที (พร้อมสลับ "Filter by" ให้ตรงกับคอลัมน์ที่คลิก) และคลิกที่ป้าย <strong>Idol</strong>, <strong>Type</strong> หรือ <strong>Event</strong> เพื่อเพิ่มค่านั้นเข้าตัวกรองที่เกี่ยวข้อง &mdash; คลิกค่าอื่นในแถวอื่นต่อได้เรื่อย ๆ เพื่อเพิ่มเข้าไปในตัวกรองแบบหลายค่า</p>
                                    <h6>การเรียงลำดับ</h6>
                                    <p>บนมือถือ เลือกฟิลด์และทิศทางการเรียงเหนือการ์ดรายการซื้อ</p>
                                    <p>คลิกที่หัวคอลัมน์ในตารางเพื่อเรียงลำดับ คลิกซ้ำเพื่อสลับระหว่าง <i class="bi bi-sort-up"></i> น้อย &rarr; มาก และ <i class="bi bi-sort-down"></i> มาก &rarr; น้อย</p>
                                    <h6>จำนวนรายการต่อหน้า</h6>
                                    <p>มุมล่างซ้ายของตารางมีตัวเลือกจำนวนแถวต่อหน้า (20 ค่าเริ่มต้น / 50 / 100 / 200)</p>
                                    <h6>Summary Cards</h6>
                                    <p>ด้านบนหน้ารายการซื้อแสดงสรุป 4 ค่า (เปลี่ยนตามตัวกรองที่ใช้):</p>
                                    <ul class="mb-0">
                                        <li><strong>Total Items</strong> &mdash; จำนวนรายการ</li>
                                        <li><strong>Total Quantity</strong> &mdash; จำนวนชิ้นรวม</li>
                                        <li><strong>Total Spending</strong> &mdash; ยอดเงินรวม</li>
                                        <li><strong>Avg. per Item</strong> &mdash; ค่าใช้จ่ายเฉลี่ยต่อรายการ</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reports -->
            <section class="card nl-help-article" id="reports" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-pink"><i class="bi bi-bar-chart-line"></i></div>
                        <h2 class="mb-0">รายงาน</h2>
                    </div>
                    <p class="text-muted">หน้า <strong>Report</strong> แสดงการวิเคราะห์ข้อมูลใน <strong>14 มุมมอง (tab)</strong> จัดกลุ่มเป็น dropdown พร้อมกราฟแบบ interactive &mdash; tab ที่โหลดข้อมูลมากจะ lazy-load ครั้งแรกที่เปิด (งบประมาณดูได้ที่หน้า <a href="#budget">งบประมาณ</a> แยกต่างหาก)</p>

                    <div class="tip-box mb-3">
                        <i class="bi bi-calendar-range"></i> <strong>เลือกช่วงวันที่</strong> &mdash; แถบ "ช่วงเวลา" เหนือ tab เลือกได้ว่าจะดู <strong>ทั้งหมด</strong>, <strong>12 เดือนล่าสุด</strong>, <strong>รายปี</strong> หรือ <strong>กำหนดช่วงเอง</strong> ทุก tab จะแสดงผลตามช่วงที่เลือก (กรองตามวันที่สั่ง) และระบบจะจำช่วงไว้ในเบราว์เซอร์
                        <ul class="small mb-0 mt-1">
                            <li><strong>By Event / Event Summary</strong> กรองตาม <strong>วันจัดงาน</strong> &mdash; แสดงงานที่คาบเกี่ยวกับช่วง พร้อมรายการทั้งหมดที่ผูกกับงาน แม้จะสั่งซื้อก่อนช่วง</li>
                            <li><strong>Inactive</strong> ใช้แค่ <strong>วันสิ้นสุด</strong> ของช่วงเป็นวันอ้างอิง ("ณ วันนั้น ใครไม่ได้ซื้อมากี่วัน")</li>
                        </ul>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-grid-1x2 text-primary"></i> Overview (ภาพรวม)</h6>
                                <p class="small text-muted mb-0">หน้า landing แสดง KPI cards (ยอดรวม จำนวน เฉลี่ย MoM%), กราฟแนวโน้มรายเดือน, Top 5 สมาชิก และ doughnut chart ตามประเภท/ค่าย</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar3 text-primary"></i> Monthly (รายเดือน)</h6>
                                <p class="small text-muted mb-2">กราฟแท่ง (ยอดเงิน) + กราฟเส้น (จำนวน) รายเดือน</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกที่แท่งกราฟเดือนใดก็ได้</strong> เพื่อดูรายละเอียดรายวัน พร้อม breakdown ตามประเภทและไอดอล
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-graph-up-arrow text-primary"></i> Trends (แนวโน้ม)</h6>
                                <p class="small text-muted mb-0">กราฟยอดสะสม (cumulative) + กราฟเปลี่ยนแปลงรายเดือน (MoM%) สีเขียว/แดง พร้อม <strong>ประมาณการเดือนปัจจุบัน</strong> จากยอดจ่ายจริง</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-week text-primary"></i> Seasonality (ฤดูกาล)</h6>
                                <p class="small text-muted mb-0">ยอดใช้จ่ายตามวันในสัปดาห์ (จ.–อา.) และตามเดือนในรอบปี &mdash; ช่วยหาช่วงเวลาที่ซื้อบ่อยที่สุด</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-person text-primary"></i> By Member (ตามสมาชิก)</h6>
                                <p class="small text-muted mb-2">อันดับสมาชิกไอดอลตามยอดใช้จ่าย</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกที่ชื่อสมาชิก</strong> เพื่อดูสัดส่วนตามประเภทสินค้า + กราฟรายเดือน
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-arrow-left-right text-primary"></i> Compare (เปรียบเทียบ)</h6>
                                <p class="small text-muted mb-0">เลือกสมาชิก 2 คนเพื่อเปรียบเทียบ side by side: summary cards, กราฟยอดรายเดือน และ grouped bars ตามประเภท</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-people text-primary"></i> By Group (ตามกลุ่ม)</h6>
                                <p class="small text-muted mb-2">ยอดใช้จ่ายรวมของแต่ละกลุ่ม/ยูนิต (นับเฉพาะ Primary Membership)</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกเพื่อขยาย</strong> ดูรายละเอียดสมาชิกในกลุ่ม
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-diagram-2 text-primary"></i> By Unit (ตามยูนิต)</h6>
                                <p class="small text-muted mb-0">รายงานระดับ Unit รวมถึง sub-unit / project membership ที่ By Group ไม่แสดง เหมาะสำหรับวงที่มียูนิตย่อย</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-building text-primary"></i> By Company (ตามค่าย)</h6>
                                <p class="small text-muted mb-2">ยอดใช้จ่ายรวมของแต่ละค่าย</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกเพื่อขยาย</strong> ดูกลุ่ม/ยูนิตภายใต้ค่าย
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-tags text-primary"></i> By Type (ตามประเภท)</h6>
                                <p class="small text-muted mb-2">อันดับประเภทสินค้าตามยอดใช้จ่าย พร้อมจำนวนรายการและจำนวนชิ้น</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกที่ชื่อประเภท</strong> เพื่อดูรายละเอียดสมาชิก กลุ่ม และค่ายที่ซื้อสินค้าประเภทนั้น
                                </div>
                                <div class="tip-box mt-2">
                                    <i class="bi bi-collection"></i> <strong>ดูหลายประเภทรวมกัน</strong> &mdash; ติ๊ก checkbox หน้าชื่อประเภทตั้งแต่ 2 ประเภทขึ้นไป (เช่น Cheki + Pin Cheki) แล้วกด <strong>ดูรวม N ประเภท</strong> จะเห็นยอดรวม สมาชิก (รวมเป็นแถวเดียวต่อคน) สัดส่วนแต่ละประเภท และกราฟรายเดือนแบบแท่งซ้อนแยกสีตามประเภท
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-event text-primary"></i> By Event (ตามงาน)</h6>
                                <p class="small text-muted mb-0">แสดงยอดใช้จ่ายต่ออีเวนต์ที่ตั้งชื่อไว้ (ดูหัวข้อ <a href="#events">จัดการอีเวนต์</a>) พร้อมลิงก์ไปหน้า Items ที่กรองตามงานนั้น ส่วนรายการที่ยังไม่ผูกกับอีเวนต์จะถูกจัดกลุ่มตาม Event Date แยกไว้ด้านล่าง + สถิติ lead-time (เวลาระหว่างสั่งซื้อถึงวันงาน: เฉลี่ย/min/max)</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-range text-primary"></i> Event Summary (สรุปอีเวนต์)</h6>
                                <p class="small text-muted mb-0">มุมมองระดับตัวอีเวนต์: แต่ละงานแสดง <strong>ช่วงวันเริ่ม–สิ้นสุด</strong>, <strong>จำนวนวัน</strong>, สถานะ <strong>กำลังจะถึง / กำลังจัด / ผ่านแล้ว</strong>, จำนวนรายการ, ยอดรวม และ <strong>ยอดเฉลี่ยต่อวัน</strong> พร้อมการ์ดสรุป (อีเวนต์ทั้งหมด, อีเวนต์หลายวัน, รวมวัน-อีเวนต์, ที่กำลังจะถึง)</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-trophy text-primary"></i> Top Items (รายการเด่น)</h6>
                                <p class="small text-muted mb-0">20 รายการที่แพงที่สุด, 20 รายการที่ซื้อบ่อยที่สุด และราคาเฉลี่ย/min/max ต่อประเภท</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-hourglass-split text-primary"></i> Inactive (ไม่เคลื่อนไหว)</h6>
                                <p class="small text-muted mb-2">สมาชิกที่ไม่มีการซื้อในช่วงที่กำหนด (30/90/180/365 วัน)</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>คลิกที่ชื่อสมาชิก</strong> เพื่อดูรายละเอียด
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Budget -->
            <section class="card nl-help-article" id="budget" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-piggy-bank"></i></div>
                        <h2 class="mb-0">งบประมาณ</h2>
                    </div>
                    <p class="text-muted">หน้า <strong>Budget</strong> ตั้งงบรายเดือนและติดตามยอดใช้จ่ายเทียบกับลิมิต พร้อมแถบสีเตือนสถานะ &mdash; เป็น <em>การเตือนเชิงภาพ</em> เท่านั้น ไม่บล็อกการเพิ่มรายการ</p>

                    <div class="accordion" id="accBudget">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#budgetManage" aria-expanded="true" aria-controls="budgetManage">
                                    <i class="bi bi-sliders me-2"></i> ตั้งงบ (Manage)
                                </button>
                            </h3>
                            <div id="budgetManage" class="accordion-collapse collapse show" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>ตั้ง <strong>งบตั้งต้นแบบประจำ (recurring default)</strong> ที่ใช้กับทุกเดือน โดยเลือกขอบเขต (scope) ได้ 5 แบบ:</p>
                                    <table class="table table-sm help-table mt-2 mb-2">
                                        <tr><th style="width:140px">Overall (ภาพรวม)</th><td>งบรวมทั้งหมดต่อเดือน</td></tr>
                                        <tr><th>By Type</th><td>งบต่อประเภทสินค้า เช่น Photocard</td></tr>
                                        <tr><th>By Company</th><td>งบต่อค่าย</td></tr>
                                        <tr><th>By Group</th><td>งบต่อกลุ่ม/ยูนิต</td></tr>
                                        <tr><th>By Member</th><td>งบต่อสมาชิก</td></tr>
                                    </table>
                                    <p class="mb-1">แต่ละงบกำหนด <strong>ลิมิต (฿)</strong> และเกณฑ์สี:</p>
                                    <ul class="mb-0">
                                        <li><span class="badge bg-success">เขียว</span> ต่ำกว่า % เหลือง</li>
                                        <li><span class="badge bg-warning text-dark">เหลือง</span> ตั้งแต่ % เหลือง ถึงก่อน % แดง</li>
                                        <li><span class="badge bg-danger">แดง</span> ตั้งแต่ % แดงขึ้นไป (เกินงบ)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetProgress" aria-expanded="false" aria-controls="budgetProgress">
                                    <i class="bi bi-bar-chart-line me-2"></i> ติดตามรายเดือน (Progress)
                                </button>
                            </h3>
                            <div id="budgetProgress" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>แท็บ <strong>Progress</strong> แสดงแถบความคืบหน้าของทุกงบในเดือนที่เลือก (ใช้ไป / ลิมิต และยอดคงเหลือ)</p>
                                    <ul class="mb-0">
                                        <li>เลือกเดือนได้จากช่อง <strong>Month</strong> ด้านบน</li>
                                        <li>กดไอคอน <i class="bi bi-pencil"></i> เพื่อ <strong>กำหนดงบเฉพาะเดือนนั้น (override)</strong> โดยไม่กระทบงบตั้งต้น</li>
                                        <li>กดไอคอน <i class="bi bi-arrow-counterclockwise"></i> เพื่อ <strong>คืนค่ากลับเป็นงบตั้งต้น</strong></li>
                                        <li>ป้าย <span class="badge bg-light text-secondary border">Default</span> = ใช้งบประจำ, <span class="badge bg-primary-subtle text-primary border">Custom</span> = override เฉพาะเดือน</li>
                                    </ul>
                                    <div class="tip-box mt-2">
                                        <i class="bi bi-info-circle"></i> งบของ Group/Company/Member คำนวณยอดด้วย membership join ชุดเดียวกับรายงาน ตัวเลขจึงตรงกัน
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetInsights" aria-expanded="false" aria-controls="budgetInsights">
                                    <i class="bi bi-graph-up-arrow me-2"></i> ภาพรวม / Insights
                                </button>
                            </h3>
                            <div id="budgetInsights" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>แท็บ <strong>ภาพรวม</strong> วิเคราะห์ยอดใช้จ่ายเทียบงบ <strong>ย้อนหลัง</strong> เพื่อตอบว่า "ที่ผ่านมาเป็นอย่างไร" (มีทั้งในหน้า Budget และแท็บ Budget ของหน้า Report)</p>
                                    <ul>
                                        <li><strong>เลือกขอบเขต (Scope)</strong> &mdash; Overall หรือ scope ใดที่มีงบ เทียบทีละ scope เพื่อเลี่ยงการนับซ้ำของหน่วยที่ซ้อนกัน</li>
                                        <li><strong>เลือกช่วงเวลา</strong> &mdash; 6 / 12 / 24 เดือนล่าสุด (ค่าเริ่มต้น 12)</li>
                                        <li><strong>การ์ด KPI</strong> &mdash; ใช้จ่ายรวม/เฉลี่ย, งบเฉลี่ย, % ใช้เฉลี่ย, จำนวนเดือนที่เกินงบ, เดือนที่ใช้สูงสุด</li>
                                        <li><strong>กราฟยอดเทียบงบรายเดือน</strong> &mdash; แท่งยอดใช้จ่าย (สีเขียว/เหลือง/แดงตามสถานะ) + เส้นลิมิต</li>
                                        <li><strong>กราฟแนวโน้ม % ของงบที่ใช้</strong> &mdash; เส้นพร้อมเส้นอ้างอิง 100%</li>
                                        <li><strong>คำแนะนำ</strong> &mdash; วิเคราะห์อัตโนมัติ เช่น เกินงบบ่อย, เกินเดือนล่าสุด, คาดว่าจะเกินตามอัตราเดือนปัจจุบัน, แนวโน้มขึ้น/ลง, ใช้ต่ำกว่างบสม่ำเสมอ (แนะนำปรับลดลิมิต) หรืออยู่ในเกณฑ์ดี</li>
                                    </ul>
                                    <div class="tip-box mb-0">
                                        <i class="bi bi-lightbulb"></i> ถ้า scope ที่เลือกมีการใช้จ่ายแต่ยังไม่ได้ตั้งงบ ระบบจะแนะนำให้ตั้งงบเพื่อเริ่มติดตาม
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetMonthly" aria-expanded="false" aria-controls="budgetMonthly">
                                    <i class="bi bi-grid-3x3 me-2"></i> ตารางรายเดือน (Monthly)
                                </button>
                            </h3>
                            <div id="budgetMonthly" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>แท็บ <strong>Monthly</strong> แสดงตาราง Scopes × Months &mdash; หนึ่งแถวต่อหนึ่ง scope งบ คอลัมน์ <strong>Default</strong> ตามด้วยคอลัมน์รายเดือนตลอดทั้งปี ใช้ปุ่ม ‹ ปี › เพื่อเปลี่ยนปีที่ดู</p>
                                    <ul class="mb-0">
                                        <li>คลิกช่อง <strong>Default</strong> เพื่อแก้งบตั้งต้นแบบประจำ</li>
                                        <li>คลิกช่องเดือนใดก็ได้เพื่อ <strong>ตั้ง/override</strong> งบเฉพาะเดือนนั้น (ค่าเริ่มต้นดึงจาก override เดิมหรืองบตั้งต้น) เดือนที่ override ไว้จะถูกไฮไลต์ พร้อมปุ่มรีเซ็ตกลับเป็นค่าตั้งต้นได้ทันที</li>
                                        <li>แถวสรุปท้ายตารางรวมยอดแต่ละเดือน: <strong>งบรวม (Overall)</strong>, <strong>จัดสรรแล้ว (Allocated)</strong>, <strong>คงเหลือยังไม่จัดสรร (Unallocated)</strong> (แดงถ้าจัดสรรเกินงบรวม)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Events Management -->
            <section class="card nl-help-article" id="events" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-pink"><i class="bi bi-calendar-event"></i></div>
                        <h2 class="mb-0">จัดการอีเวนต์</h2>
                    </div>
                    <p class="text-muted">หน้า <strong>Events</strong> ใช้ตั้งชื่อ "งาน" จริง (คอนเสิร์ต แฟนมีต แฟนไซน์ ฯลฯ) แล้วผูกรายการที่ซื้อเข้ากับงานนั้น แทนที่จะมีแค่วันที่งานลอย ๆ เหมือนเดิม</p>

                    <div class="accordion" id="accEvents">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#eventAdd" aria-expanded="true" aria-controls="eventAdd">
                                    <i class="bi bi-plus-circle me-2"></i> สร้างอีเวนต์
                                </button>
                            </h3>
                            <div id="eventAdd" class="accordion-collapse collapse show" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>กดปุ่ม <strong>Add Event</strong> แล้วกรอก:</p>
                                    <table class="table table-sm help-table mt-2 mb-0">
                                        <tr><th style="width:140px">Event Name</th><td>ชื่องาน เช่น "TWICE 5th World Tour Bangkok" (ตั้งซ้ำชื่อเดิมคนละวันได้)</td></tr>
                                        <tr><th>Start Date / End Date</th><td>วันเริ่มและวันสิ้นสุดของงาน &mdash; งานหลายวัน (เช่น คอนเสิร์ต 2 วัน) ใส่ End Date ได้ ส่วนงานวันเดียว <strong>เว้น End Date ว่างไว้</strong></td></tr>
                                        <tr><th>Description</th><td>รายละเอียดเพิ่มเติม (ไม่บังคับ)</td></tr>
                                    </table>
                                    <h6 class="mt-3"><i class="bi bi-cloud-download"></i> นำเข้าจาก Idol Track</h6>
                                    <p class="mb-0">แทนที่จะพิมพ์เอง กดปุ่ม <strong>นำเข้าจาก Idol Track</strong> เพื่อเลือกงานจากปฏิทินสาธารณะของ <a href="https://idoltrack.thaicyberpoint.com" target="_blank" rel="noopener">Idol Track</a> (ตารางงานไอดอลไทย) ค้นหาได้จากชื่องาน สถานที่ หรือศิลปิน และกรองได้ว่า ทั้งหมด / ที่ผ่านมา / กำลังจะมาถึง เมื่อเลือกงาน ระบบจะเติม <strong>ชื่องาน วันเริ่ม/วันจบ</strong> และใส่ <strong>สถานที่</strong> ในช่อง Description ให้ ตรวจแล้วกด Save งานที่ยกเลิกหรือเลื่อนจะมีป้ายบอก งานที่นำเข้าจะจำแหล่งที่มาไว้ รายการจะขึ้นว่า <strong>เพิ่มแล้ว</strong> และตาราง Events จะมีลิงก์กลับไปที่ Idol Track กด <strong>ยกเลิกการเชื่อมโยง</strong> ในฟอร์มเพื่อลบลิงก์นี้ รายการถูกแคชไว้ 10 นาที ถ้าเชื่อมต่อ Idol Track ไม่ได้ จะแสดงข้อมูลที่บันทึกไว้ล่าสุดพร้อมข้อความแจ้ง admin ปิดฟีเจอร์นี้ได้ที่ <strong>ดูแลระบบ → ตั้งค่า</strong> งานที่นำเข้าไว้แล้วจะยังอยู่</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventLink" aria-expanded="false" aria-controls="eventLink">
                                    <i class="bi bi-link-45deg me-2"></i> ผูกรายการเข้ากับอีเวนต์
                                </button>
                            </h3>
                            <div id="eventLink" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>ในฟอร์มเพิ่ม/แก้ไขรายการ (หน้า Items) มีช่อง <strong>Event</strong> แบบค้นหาได้ &mdash; พิมพ์ชื่องานแล้วเลือกจากรายการ ระบบจะ <strong>เติม Event Date ให้อัตโนมัติ</strong> (ยังแก้ไขวันที่เองได้ภายหลัง) รายการที่ผูกแล้วจะมีป้ายชื่องานแสดงในตารางรายการ</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventBulk" aria-expanded="false" aria-controls="eventBulk">
                                    <i class="bi bi-collection me-2"></i> ผูกข้อมูลเก่าแบบกลุ่ม
                                </button>
                            </h3>
                            <div id="eventBulk" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>สำหรับรายการเก่าที่มี Event Date อยู่แล้วแต่ยังไม่ได้ผูกกับอีเวนต์ที่ตั้งชื่อ มี 2 วิธี:</p>
                                    <ul class="mb-0">
                                        <li><strong>Auto-assign</strong> &mdash; ในหน้า Events แต่ละแถวจะมีปุ่มแสดงจำนวนรายการที่ยังไม่ผูกซึ่งมีวันที่อยู่ <strong>ในช่วงของงาน</strong> (งานหลายวันจะนับทุกวันในช่วง) กดปุ่มเดียวผูกให้ทั้งหมด</li>
                                        <li><strong>เลือกแล้วผูกเอง</strong> &mdash; ในหน้า Items ติ๊กเลือกหลายรายการ (checkbox ซ้ายสุดของตาราง) แล้วกด <strong>Assign to Event</strong> เพื่อเลือกอีเวนต์ปลายทาง</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventUnassign" aria-expanded="false" aria-controls="eventUnassign">
                                    <i class="bi bi-x-circle me-2"></i> ยกเลิกการผูกอีเวนต์
                                </button>
                            </h3>
                            <div id="eventUnassign" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>หากผูกอีเวนต์ผิด สามารถปลดออกได้โดยไม่ต้องลบอะไร:</p>
                                    <ul class="mb-0">
                                        <li><strong>ทีละรายการ</strong> &mdash; เปิดแก้ไขรายการ แล้วกดปุ่ม <i class="bi bi-x-lg"></i> ข้างช่อง Event เพื่อล้างในคลิกเดียว (Event Date ของรายการยังคงอยู่)</li>
                                        <li><strong>แบบกลุ่ม</strong> &mdash; ในหน้า Items ติ๊กเลือกหลายรายการ แล้วกด <strong>Unassign</strong> ในแถบเครื่องมือเพื่อปลดอีเวนต์ออกพร้อมกัน</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventFilter" aria-expanded="false" aria-controls="eventFilter">
                                    <i class="bi bi-funnel me-2"></i> กรองรายการตามอีเวนต์
                                </button>
                            </h3>
                            <div id="eventFilter" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p class="mb-0">ในหน้า Items ตัวกรอง <strong>Event</strong> เลือกได้หลายอีเวนต์พร้อมกัน (เหมือนตัวกรอง Idol/Type) และคลิกจำนวนรายการในหน้า Events ก็พาไปหน้า Items ที่กรองตามอีเวนต์นั้นทันที</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventTicket" aria-expanded="false" aria-controls="eventTicket">
                                    <i class="bi bi-ticket-perforated me-2"></i> การตรวจจับ Ticket
                                </button>
                            </h3>
                            <div id="eventTicket" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>แต่ละแถวอีเวนต์จะมี badge สถานะ ticket ให้ตรวจสอบได้ว่าอีเวนต์ที่ต้องเสียเงินได้บันทึกตั๋วเข้างานไว้แล้วหรือยัง:</p>
                                    <table class="table table-sm help-table mt-2 mb-2">
                                        <tr><th style="width:160px"><span class="badge bg-success">มี ticket แล้ว</span></th><td>มีรายการที่เชื่อมกับอีเวนต์นี้อย่างน้อย 1 รายการที่ใช้ประเภทซึ่งตั้งค่าเป็น Ticket ไว้ (ดู <a href="#types">จัดการประเภทสินค้า</a>)</td></tr>
                                        <tr><th><span class="badge bg-warning text-dark">ยังไม่มี ticket</span></th><td>ยังไม่มีรายการที่ตรงกับประเภท Ticket &mdash; อาจยังไม่ได้บันทึกการซื้อตั๋ว</td></tr>
                                        <tr><th><span class="badge bg-secondary">เข้าฟรี</span></th><td>อีเวนต์นี้ถูกตั้งค่าเป็น <strong>เข้าฟรี (ไม่ต้องใช้ตั๋ว)</strong> ในฟอร์มแก้ไข จึงไม่ถูกนับเป็นการแจ้งเตือน</td></tr>
                                        <tr><th><span class="badge bg-secondary">ไม่ได้ไป</span></th><td>อีเวนต์นี้ถูกตั้งค่าเป็น <strong>ไม่ได้ไปงานนี้ (สั่งแต่สินค้า)</strong> ในฟอร์มแก้ไข &mdash; ไม่ได้ไปงาน แต่มีการสั่งของที่เกี่ยวข้องไว้ จึงไม่ถูกนับเป็นการแจ้งเตือนเช่นกัน</td></tr>
                                    </table>
                                    <p class="mb-0">ต้องตั้งค่าอย่างน้อย 1 ประเภทเป็น <strong>เป็นประเภท Ticket</strong> ในหน้า <a href="#types">จัดการประเภทสินค้า</a> ก่อน มิฉะนั้นหน้า Events จะแสดงข้อความแนะนำการตั้งค่าแทน badge สถานะ และแถบด้านข้างจะแสดงจำนวนอีเวนต์ที่ยังไม่มี ticket ด้วย</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tip-box mb-0">
                        <i class="bi bi-info-circle"></i> ลบอีเวนต์จะแค่ <strong>ยกเลิกการผูก</strong> รายการที่เชื่อมอยู่ (event_id กลับเป็นว่าง) &mdash; ไม่ลบรายการสินค้า
                    </div>
                </div>
            </section>

            <!-- Idol Management -->
            <section class="card nl-help-article" id="idols" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-blue"><i class="bi bi-people"></i></div>
                        <h2 class="mb-0">จัดการข้อมูลไอดอล</h2>
                    </div>
                    <p class="text-muted">จัดการโครงสร้างลำดับชั้นของไอดอล &mdash; ตั้งแต่ v1.5 รองรับการย้ายวงและชื่อซ้ำ</p>

                    <h6>โครงสร้างลำดับชั้น</h6>
                    <div class="border rounded p-3 mb-3" style="background:#f9fafb; font-family: monospace; font-size:13px;">
                        <i class="bi bi-building"></i> <strong>Company</strong> (ค่าย)<br>
                        <span class="ms-3"><i class="bi bi-people"></i> <strong>Group / Unit</strong> (กลุ่ม / ยูนิต)</span><br>
                        <span class="ms-5"><i class="bi bi-person"></i> <strong>Member</strong> (สมาชิก) &mdash; ผูกกับวงผ่าน <strong>Membership</strong> (มีช่วงเวลา)</span>
                    </div>

                    <div class="accordion" id="accIdols">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#idolAdd" aria-expanded="true" aria-controls="idolAdd">
                                    <i class="bi bi-plus-circle me-2"></i> เพิ่ม / แก้ไข Entity
                                </button>
                            </h3>
                            <div id="idolAdd" class="accordion-collapse collapse show" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <ol>
                                        <li>กดปุ่ม <span class="shortcut-key">Add Entity</span></li>
                                        <li>กรอก <strong>Name</strong>, เลือก <strong>Category</strong> (company / group / unit / member)</li>
                                        <li>เลือก <strong>Parent</strong> (สังกัดเริ่มต้น) &mdash; สำหรับ Member จะใช้เป็นกลุ่มหลักอัตโนมัติ</li>
                                        <li><strong>Display Hint</strong> (ทางเลือก) &mdash; ใส่ label สั้น ๆ เช่น <code>ITZY</code>, <code>AKB48 Team A</code> เพื่อแยกเวลามีชื่อซ้ำ</li>
                                        <li>กดปุ่ม <strong>Save</strong> &mdash; ถ้าเป็น Member ระบบจะสร้าง Primary Membership ให้อัตโนมัติจาก Parent</li>
                                    </ol>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>Tip:</strong> ถ้าตั้งชื่อซ้ำกับ Member ที่มีอยู่แล้ว ระบบจะเตือนและช่วยเติม Display Hint จาก Parent ให้อัตโนมัติ (แก้ได้)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolMembership" aria-expanded="false" aria-controls="idolMembership">
                                    <i class="bi bi-arrow-left-right me-2"></i> Membership &mdash; ย้ายวง / ติดตามประวัติสังกัด
                                </button>
                            </h3>
                            <div id="idolMembership" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <p>ตั้งแต่ v1.5 ทุก Member เก็บ <strong>ประวัติการสังกัด</strong> เป็นช่วงเวลา (start_date &rarr; end_date) ทำให้รายงาน By Group แยก items ก่อน/หลังย้ายวงได้อย่างถูกต้องโดยอัตโนมัติ ตามวันที่ใน Order Date ของแต่ละ item</p>

                                    <h6 class="mt-3">ดูและจัดการ Memberships</h6>
                                    <ol>
                                        <li>เข้าหน้า <strong>Idols</strong> แล้วกดไอคอน <i class="bi bi-pencil"></i> แก้ไขที่ Member ที่ต้องการ</li>
                                        <li>เลื่อนลงไปส่วน <strong>Memberships</strong> ในฟอร์ม &mdash; แสดงรายการ (Group, ช่วงวันที่, primary/sub-unit)</li>
                                    </ol>

                                    <h6>กรณีย้ายวง (วิธีเร็วสุด)</h6>
                                    <ol>
                                        <li>กดปุ่ม <span class="shortcut-key">Move to new group</span></li>
                                        <li>เลือกวงใหม่ + ระบุวันที่ที่เริ่มสังกัดวงใหม่ (Move date)</li>
                                        <li>กด <strong>Save</strong> &mdash; ระบบจะปิด membership ปัจจุบันที่ <em>Move date &minus; 1</em> และเปิดอันใหม่ที่ Move date โดยอัตโนมัติ</li>
                                    </ol>

                                    <h6>เพิ่ม Membership แบบกำหนดเอง</h6>
                                    <ul>
                                        <li>กด <span class="shortcut-key">Add membership</span> เพื่อเพิ่ม membership คู่ขนาน (เช่น sub-unit, project group)</li>
                                        <li><strong>Primary</strong> (ติ๊กถูก) = วงหลัก ใช้คิดในรายงาน By Group / By Company &mdash; ต้องมีแค่ 1 ช่วง ณ เวลาเดียวเท่านั้น</li>
                                        <li><strong>Sub-unit</strong> (ไม่ติ๊ก) = แสดงเฉพาะใน drill-down ของวง (ไม่นับซ้ำในยอดรวม)</li>
                                    </ul>
                                    <div class="tip-box">
                                        <i class="bi bi-info-circle"></i> <strong>คำเตือน Overlap:</strong> ถ้ามี Primary 2 ช่วงซ้อนกัน ระบบจะเตือนแต่ยังบันทึกได้ (เพื่อให้แก้ไขย้อนหลังได้สะดวก)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolDuplicate" aria-expanded="false" aria-controls="idolDuplicate">
                                    <i class="bi bi-people-fill me-2"></i> ชื่อซ้ำ / Display Hint
                                </button>
                            </h3>
                            <div id="idolDuplicate" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <p>v1.5 อนุญาตให้มี Member ชื่อเดียวกันได้หลายคน (เช่น "Yuna" ใน ITZY และ AKB48) ระบบใช้ <strong>Display Hint</strong> ในการแยกแยะใน UI และใช้ <strong>idol_id</strong> ภายใต้ใน DB</p>

                                    <h6>เวลาเพิ่ม Item ที่ชื่อ Idol ซ้ำ</h6>
                                    <ul>
                                        <li>ในฟอร์ม Add Item ถ้าพิมพ์ชื่อที่ตรงกับสมาชิกหลายคน ระบบจะขึ้นปุ่มให้เลือกว่าหมายถึงคนไหน เช่น <code>Yuna [ITZY]</code> หรือ <code>Yuna [AKB48]</code></li>
                                        <li>เมื่อเลือกแล้วระบบจะผูก item เข้ากับ entity ที่ถูกต้องและ save อัตโนมัติ</li>
                                    </ul>

                                    <h6>Ambiguous Mappings (รายชื่อค้าง)</h6>
                                    <p>หาก items เก่าที่ import มาก่อนหน้านี้ใช้ชื่อกำกวม จะค้างอยู่ใน <strong>Ambiguous Mappings panel</strong> ในหน้า Idols (ฝั่งขวา) และมี <em>banner เตือน</em> ที่หน้า Items ด้วย</p>
                                    <ol>
                                        <li>กดปุ่ม <span class="shortcut-key">Resolve Conflicts</span></li>
                                        <li>ระบบจะแสดงรายชื่อกำกวมพร้อม candidate ทุกตัว</li>
                                        <li>คลิกที่ candidate ที่ต้องการเพื่อ bulk-remap items ทุกอันที่มีชื่อเดียวกันไปยัง entity นั้น</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolUnmapped" aria-expanded="false" aria-controls="idolUnmapped">
                                    <i class="bi bi-question-circle me-2"></i> Unmapped Names &amp; Tree Stats
                                </button>
                            </h3>
                            <div id="idolUnmapped" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <h6>Unmapped Names</h6>
                                    <p>ระบบตรวจจับชื่อ Idol ใน items ที่ยังไม่มี entity และแสดงเป็นรายการ <strong>Quick Add</strong> เพื่อสร้าง Member ใหม่ได้ในคลิกเดียว เมื่อสร้างแล้วระบบจะ <em>auto-backfill</em> idol_id ของ items ที่ใช้ชื่อตรงกันให้อัตโนมัติ (เฉพาะกรณีไม่กำกวม)</p>
                                    <h6>Tree Stats</h6>
                                    <ul class="mb-0">
                                        <li>แต่ละ entity แสดงสถิติ <strong>จำนวนรายการ</strong> และ <strong>ยอดใช้จ่ายรวม</strong></li>
                                        <li>Member ที่มีประวัติ membership มากกว่า 1 จะมีไอคอน <i class="bi bi-arrow-left-right text-info"></i> ข้างชื่อ</li>
                                        <li>Member ที่ตั้งค่า Display Hint จะแสดงเป็น <code>Name [hint]</code> ในต้นไม้</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Type Management -->
            <section class="card nl-help-article" id="types" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-amber"><i class="bi bi-tags"></i></div>
                        <h2 class="mb-0">จัดการประเภทสินค้า</h2>
                    </div>
                    <p class="text-muted">จัดการหมวดหมู่ประเภทสินค้า เช่น Photocard, T-Shirt, Lightstick</p>

                    <ol>
                        <li>กดปุ่ม <span class="shortcut-key">Add Type</span></li>
                        <li>กรอก <strong>Name</strong> (ชื่อประเภท), <strong>Description</strong> (คำอธิบาย), <strong>Sort Order</strong> (ลำดับ)</li>
                        <li>ติ๊ก <strong>เป็นประเภท Ticket</strong> ถ้าประเภทนี้ใช้แทนตั๋วเข้างานอีเวนต์</li>
                        <li>ติ๊ก <strong>ไม่นับในรายงาน</strong> ถ้าไม่ต้องการให้ประเภทนี้ถูกนับในยอดรวมปกติ</li>
                        <li>กดปุ่ม <strong>Save</strong></li>
                    </ol>

                    <p class="small text-muted mb-2">แต่ละประเภทจะแสดงสถิติ: จำนวนแถว, จำนวนชิ้น, ยอดใช้จ่ายรวม นอกจากนี้ยังมีระบบ <strong>Unmapped Names</strong> เพื่อตรวจจับชื่อ Type ที่ยังไม่ได้เพิ่มในระบบ</p>
                    <p class="small text-muted mb-2"><strong>เป็นประเภท Ticket</strong> ใช้เป็นข้อมูลให้หน้า <a href="#events">Events</a> ตรวจจับสถานะ ticket &mdash; ตั้งค่าได้มากกว่า 1 ประเภท (เช่น "Ticket" และ "VIP Ticket") ถ้าใช้ชื่อประเภทต่างกันในการบันทึกตั๋ว</p>

                    <h6 class="mt-3">ไม่นับในรายงาน</h6>
                    <p class="small text-muted mb-2">สำหรับรายจ่ายที่อยากบันทึกไว้แต่ไม่ใช่ของสะสมของตัวเอง &mdash; เช่น ค่าเดินทางไปงาน ของฝากที่ซื้อให้คนอื่น หรือของที่ซื้อมาขายต่อ รายการของประเภทที่ติ๊กไว้จะไม่ถูกนับใน KPI หน้าแดชบอร์ด รายงานทุกแท็บ งบประมาณ ตารางรายการ และไฟล์ส่งออก Excel</p>
                    <p class="small text-muted mb-2"><strong>ข้อมูลไม่ได้ถูกลบหรือซ่อนแบบเงียบๆ</strong> ยอดที่ถูกกันออกจะแสดงให้เห็นเสมอ &mdash; ในกล่องสรุปของหน้า Types, เป็นข้อความ &ldquo;ไม่รวม &#3647;X&rdquo; ใต้ยอดรวมบนแดชบอร์ด และเป็นแถบแจ้งเตือนบนหน้า Reports กับ Items ทุกหน้ามีสวิตช์ <strong>รวมประเภทที่ยกเว้น</strong> ให้เปิดดูได้ และค่านี้ใช้ร่วมกันทุกหน้า ในหน้า Items ยังกรองด้วยประเภทนั้นตรงๆ เพื่อดูรายการได้เสมอไม่ว่าสวิตช์จะเปิดหรือปิด</p>
                    <p class="small text-muted mb-2">มีข้อยกเว้น 2 อย่างที่ควรรู้: <a href="#budget">งบประมาณ</a> ที่ตั้งเป้าไปที่ประเภทที่ยกเว้นโดยตรงจะยังนับยอดเต็มจำนวน (เพราะตั้งใจเจาะจงไปที่ประเภทนั้น) และหน้า <a href="#events">Events</a> จะยังนับทุกรายการสำหรับการตรวจจับ ticket &mdash; ไม่งั้นตั๋วที่ซื้อให้เพื่อนจะทำให้ขึ้น &ldquo;ยังไม่มี ticket&rdquo; ผิดๆ</p>
                    <p class="small text-muted mb-2"><strong>ถ้าเปลี่ยนชื่อประเภท</strong> รายการเดิมจะยังใช้ชื่อเก่าและหลุดจากการยกเว้น ทำให้ยอดกลับเข้ามาในทุกรายงานทันที ระบบจะตรวจพบตอนกดบันทึกและถามว่าต้องการเปลี่ยนชื่อในรายการเหล่านั้นด้วยหรือไม่ &mdash; ควรตอบตกลง ยกเว้นตั้งใจจะแยกประเภท</p>

                    <h3 class="h6 mt-3">พรีเซ็ตรายการ (Item Presets)</h3>
                    <p class="small text-muted mb-2">ใช้กับของที่ซื้อซ้ำบ่อยในราคาเดิม เช่น <strong>Cheki &#3647;300</strong>, <strong>Deco Cheki</strong> (ประเภท Pin Cheki &#3647;500), <strong>Poster A4 &#3647;350</strong> เปิดเมนู <a href="presets.php">พรีเซ็ตรายการ</a> เพื่อกรอกชื่อบนปุ่ม ประเภท ราคา และชื่อสินค้า (ไม่บังคับ) ใช้ปุ่ม <strong>ทำสำเนา</strong> เพื่อคัดลอกพรีเซ็ตเดิมมาแก้ก่อนบันทึกใหม่</p>
                    <p class="small text-muted mb-2">ในฟอร์ม <strong>เพิ่มรายการ</strong> และ <strong>Clone</strong> จะมีช่อง <strong>Preset</strong> แบบ dropdown อยู่ด้านบน เลือกแล้วระบบเติมประเภทกับราคาให้ ส่วน Title จะเติมให้เฉพาะตอนช่องยังว่าง <strong>ราคายังแก้ได้</strong> ก่อนกดบันทึก (ระบบจะเลือกช่องราคาไว้ให้พิมพ์ทับได้ทันที และขึ้นข้อความ &ldquo;ปรับจากราคา preset&rdquo; เมื่อราคาไม่ตรงกับ preset) ตอนแก้ไขรายการเดิมจะไม่มีช่อง Preset</p>
                    <p class="small text-muted mb-2">รายการ<strong>ไม่ได้ผูก</strong>กับ preset แก้ราคาหรือลบ preset ภายหลังได้โดยรายการที่บันทึกไปแล้วและรายงานย้อนหลังจะไม่เปลี่ยน</p>
                    <h6 class="mt-2">Members by Type</h6>
                    <p class="small text-muted mb-0">ด้านล่างของหน้า Types มีส่วน <strong>Members by Type</strong> แสดง accordion รายชื่อสมาชิก กลุ่ม และค่ายที่ซื้อสินค้าในแต่ละประเภท พร้อมสถิติจำนวนรายการ จำนวนชิ้น และยอดใช้จ่าย</p>
                </div>
            </section>

            <!-- User Management -->
            <section class="card nl-help-article" id="users" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-person-gear"></i></div>
                        <h2 class="mb-0">จัดการผู้ใช้งาน</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> จัดการบัญชีผู้ใช้ ยกเว้นการเปลี่ยนรหัสผ่านตัวเอง (ทุก role ทำได้)</p>

                    <h6>สร้างผู้ใช้ใหม่</h6>
                    <ol>
                        <li>กดปุ่ม <span class="shortcut-key">Add User</span></li>
                        <li>กรอก Username, Password, Display Name</li>
                        <li>เลือก Role: <code>admin</code> (เข้าถึงทุกฟีเจอร์) หรือ <code>user</code> (ใช้งานทั่วไป)</li>
                        <li>กดปุ่ม <strong>Save</strong></li>
                    </ol>

                    <h6>เปลี่ยนรหัสผ่าน</h6>
                    <p class="small text-muted mb-0">ผู้ใช้ทุกคนสามารถเปลี่ยนรหัสผ่านของตัวเองได้ โดยกดปุ่ม <strong>Change Password</strong> ในหน้า Users</p>
                </div>
            </section>

            <!-- Backup & Restore -->
            <section class="card nl-help-article" id="backup" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-cyan"><i class="bi bi-database"></i></div>
                        <h2 class="mb-0">สำรองและกู้คืนข้อมูล</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> สร้าง snapshot ของฐานข้อมูล เพื่อสำรองหรือกู้คืนข้อมูล</p>

                    <table class="table table-sm help-table">
                        <tr>
                            <th style="width:160px"><i class="bi bi-plus-circle text-success"></i> Create Backup</th>
                            <td>สร้าง backup ใหม่ พร้อมตั้งชื่อ label (ไม่บังคับ)</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-arrow-counterclockwise text-primary"></i> Restore</th>
                            <td>กู้คืนข้อมูลจาก backup ที่เลือก</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-download text-info"></i> Download</th>
                            <td>ดาวน์โหลดไฟล์ backup เก็บไว้ในเครื่อง</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-upload text-warning"></i> Upload</th>
                            <td>อัปโหลดไฟล์ backup ที่เคยดาวน์โหลดกลับเข้าระบบ</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-trash text-danger"></i> Delete</th>
                            <td>ลบ backup ที่ไม่ต้องการ</td>
                        </tr>
                    </table>
                    <div class="tip-box">
                        <i class="bi bi-shield-check"></i> <strong>Auto-backup:</strong> ระบบจะสร้าง backup อัตโนมัติก่อนทำการ Restore ทุกครั้ง เพื่อป้องกันข้อมูลสูญหาย
                    </div>
                </div>
            </section>

            <!-- Excel Import -->
            <section class="card nl-help-article" id="import" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-file-earmark-excel"></i></div>
                        <h2 class="mb-0">นำเข้าข้อมูลจาก Excel</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> นำเข้าข้อมูลจากไฟล์ <code>.xlsx</code></p>

                    <?php if (!ALLOW_IMPORT): ?>
                    <div class="warning-box">
                        <i class="bi bi-exclamation-triangle"></i> <strong>ปิดอยู่:</strong> ฟีเจอร์นี้ถูกปิดอยู่ เปิดใช้งานโดยตั้งค่า <code>ALLOW_IMPORT = true</code> ใน <code>config.php</code>
                    </div>
                    <?php endif; ?>

                    <h6>วิธีใช้งาน</h6>
                    <ol>
                        <li>เตรียมไฟล์ <code>.xlsx</code> ที่มีคอลัมน์: Order Date, Event Date, Title, Idol, Type, Price per Qty, Qty</li>
                        <li>กดปุ่ม <span class="shortcut-key">Import Excel</span> ที่หน้า Items</li>
                        <li>เลือกไฟล์ แล้วยืนยันการนำเข้า</li>
                    </ol>
                    <div class="warning-box">
                        <i class="bi bi-exclamation-triangle"></i> <strong>ระวัง:</strong> การ Import จะ<strong>ลบข้อมูลเดิมทั้งหมด</strong>ก่อนนำเข้าข้อมูลใหม่ ควรสำรองข้อมูลก่อนเสมอ!
                    </div>
                </div>
            </section>

            <!-- Role Permissions -->
            <section class="card nl-help-article" id="roles" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-red"><i class="bi bi-shield-lock"></i></div>
                        <h2 class="mb-0">สิทธิ์การใช้งาน</h2>
                    </div>
                    <p class="text-muted">ระบบแบ่งสิทธิ์เป็น 2 ระดับ</p>
                    <table class="table table-sm help-table table-bordered">
                        <thead>
                            <tr><th>ฟีเจอร์</th><th class="text-center" style="width:80px">Admin</th><th class="text-center" style="width:80px">User</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>ดู / เพิ่ม / แก้ไข / ลบ รายการสินค้า</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>ดูรายงาน</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>จัดการไอดอล (Idols)</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>จัดการประเภทสินค้า (Types)</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>เปลี่ยนรหัสผ่านตัวเอง</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>นำเข้า Excel</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>สำรอง / กู้คืนข้อมูล</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>จัดการผู้ใช้งาน</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>Re-seed ข้อมูลไอดอล</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- FAQ -->
            <section class="card nl-help-article" id="faq" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-amber"><i class="bi bi-chat-dots"></i></div>
                        <h2 class="mb-0">FAQ - คำถามที่พบบ่อย</h2>
                    </div>

                    <div class="accordion" id="accFaq">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                    ลืมรหัสผ่าน Admin ทำอย่างไร?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-1">ถ้าใช้ Docker ให้ลบฐานข้อมูลแล้วเริ่มใหม่:</p>
                                    <code>docker compose down -v && docker compose up -d</code>
                                    <p class="mt-2 mb-1">ถ้าใช้ Manual ให้ลบไฟล์ <code>database.sqlite</code> แล้วเปิดเว็บใหม่</p>
                                    <div class="warning-box">
                                        <i class="bi bi-exclamation-triangle"></i> วิธีนี้จะลบข้อมูลทั้งหมด ควรสำรองข้อมูลก่อน
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Unmapped Names คืออะไร?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">เมื่อคุณบันทึกรายการสินค้าโดยพิมพ์ชื่อ Idol หรือ Type ที่ยังไม่ได้สร้างในหน้า Idols/Types ระบบจะแสดงชื่อเหล่านั้นเป็น "Unmapped Names" พร้อมปุ่ม Quick Add เพื่อให้คุณเพิ่มเข้าระบบได้อย่างรวดเร็ว การจัดกลุ่ม (map) จะช่วยให้รายงาน By Group / By Company ทำงานได้ถูกต้อง</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqSync" aria-expanded="false" aria-controls="faqSync">
                                    เพิ่มไอดอล/ประเภท/อีเวนต์ในอีกแท็บแล้ว ทำไมหน้ารายการไม่เห็นของใหม่?
                                </button>
                            </h3>
                            <div id="faqSync" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">ตั้งแต่ v1.9.12 ไม่ต้อง reload หน้าแล้ว เมื่อคุณเพิ่ม/แก้/ลบ <strong>ไอดอล</strong> (หน้า Idols), <strong>ประเภท</strong> (หน้า Types) หรือ <strong>อีเวนต์</strong> (หน้า Events) ในอีกแท็บ ดรอปดาวน์และตัวกรองในหน้า <strong>Items</strong> จะอัพเดทข้อมูลใหม่ให้อัตโนมัติ &mdash; ทันทีถ้าเปิดทั้งสองแท็บคู่กัน หรืออย่างช้าเมื่อสลับกลับมาที่แท็บ Items และตัวกรองที่คุณเลือกไว้จะไม่ถูกล้าง</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqMove" aria-expanded="false" aria-controls="faqMove">
                                    ไอดอลย้ายวง ทำยังไงให้รายงานก่อน/หลังย้ายแยกกัน?
                                </button>
                            </h3>
                            <div id="faqMove" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <ol class="mb-2">
                                        <li>ไปหน้า <strong>Idols</strong> &rarr; กดไอคอน <i class="bi bi-pencil"></i> ที่ Member ที่ย้ายวง</li>
                                        <li>เลื่อนลงไปส่วน <strong>Memberships</strong> &rarr; กดปุ่ม <span class="shortcut-key">Move to new group</span></li>
                                        <li>เลือกวงใหม่ + ระบุวันที่เริ่มสังกัด (Move date) &rarr; กด Save</li>
                                    </ol>
                                    <p class="mb-0">ระบบจะปิด membership ปัจจุบันที่ <em>Move date &minus; 1</em> และเปิดอันใหม่ที่ Move date รายงาน By Group/By Company จะใช้ <code>order_date</code> ของแต่ละ item เทียบกับช่วง membership เพื่อ map เข้าวงที่ถูกต้องโดยอัตโนมัติ &mdash; <strong>ไม่ต้องแก้ items เก่าเอง</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqDuplicate" aria-expanded="false" aria-controls="faqDuplicate">
                                    มีไอดอลชื่อซ้ำกัน 2 คน คนละวง ทำยังไง?
                                </button>
                            </h3>
                            <div id="faqDuplicate" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p>v1.5 รองรับชื่อซ้ำได้ ใช้ <strong>Display Hint</strong> แยกใน UI:</p>
                                    <ol>
                                        <li>เพิ่มทั้ง 2 Member ตามปกติ ใช้ชื่อจริง (เช่น "Yuna" 2 entity)</li>
                                        <li>กรอก <strong>Display Hint</strong> ของแต่ละคน เช่น <code>ITZY</code> และ <code>AKB48</code></li>
                                        <li>ใน Tree View จะเห็นเป็น <code>Yuna [ITZY]</code> และ <code>Yuna [AKB48]</code></li>
                                        <li>เวลาเพิ่ม Item ที่ชื่อกำกวม ฟอร์มจะให้เลือกว่าหมายถึงคนไหน</li>
                                    </ol>
                                    <p class="mb-0">หาก items เก่ามีชื่อกำกวมอยู่แล้ว ระบบจะเตือนผ่าน <strong>Ambiguous Mappings panel</strong> ที่หน้า Idols และมี banner ที่หน้า Items กดปุ่ม <span class="shortcut-key">Resolve Conflicts</span> เพื่อ map ทีละรายการ</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    ข้อมูลเก็บอยู่ที่ไหน?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <table class="table table-sm help-table mb-0">
                                        <tr><th style="width:100px">Docker</th><td>ข้อมูลเก็บใน Docker volume ชื่อ <code>app-data</code> ที่ path <code>data/database.sqlite</code></td></tr>
                                        <tr><th>Manual</th><td>ข้อมูลเก็บในไฟล์ <code>database.sqlite</code> ที่ root ของโปรเจกต์</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    ปิดระบบ Login ได้ไหม?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-1">ได้ เหมาะสำหรับใช้งานส่วนตัว แก้ไขไฟล์ <code>config.php</code>:</p>
                                    <code>define('AUTH_ENABLED', false);</code>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                    รายงาน By Group / By Company ไม่แสดงข้อมูล?
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">ต้องตั้งค่าโครงสร้างลำดับชั้นในหน้า <strong>Idols</strong> ก่อน โดยเพิ่ม Company, Group/Unit, Member พร้อมระบุ Parent ให้ถูกต้อง และชื่อสมาชิกต้องตรงกับชื่อ Idol ที่ใช้ในรายการสินค้า</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                                    ย้ายข้อมูลไปเครื่องอื่นทำอย่างไร?
                                </button>
                            </h3>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <ol class="mb-0">
                                        <li>สร้าง Backup ในหน้า Backup แล้ว <strong>Download</strong> ไฟล์เก็บไว้</li>
                                        <li>ติดตั้ง Numa Log ในเครื่องใหม่</li>
                                        <li>เข้าหน้า Backup แล้ว <strong>Upload</strong> ไฟล์ backup</li>
                                        <li>กด <strong>Restore</strong> เพื่อกู้คืนข้อมูล</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <p class="nl-help-footer">Numa Log v<?= APP_VERSION ?> <a href="#help-top">กลับด้านบน</a></p>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/help.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</body>
</html>
