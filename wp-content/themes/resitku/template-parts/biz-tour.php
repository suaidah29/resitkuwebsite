<?php
$steps = [
    ['tour-1-jualan.webp', 'Jualan', 'Sales', 'Hantar invois, nampak siapa dah bayar', 'Send invoices, see who has paid', 'Invois, sebut harga dan resit di satu tempat. Setiap invois ada status, jadi anda tahu siapa perlu diingatkan.', 'Invoices, quotations and receipts in one place. Every invoice has a status, so you know who needs a reminder.'],
    ['tour-2-belian.webp', 'Belian', 'Purchases', 'Tahu apa yang anda berhutang, dan bila', 'Know what you owe, and when', 'Bil pembekal dan pembayaran tersusun, dengan umur hutang supaya tiada bayaran tertinggal.', 'Supplier bills and payments stay organised, with aging so no payment slips through.'],
    ['tour-3-bank.webp', 'Bank', 'Banking', 'Padankan penyata bank dengan buku', 'Match bank statements to your books', 'Muat naik penyata, dan semak baris demi baris. Tiada lagi tertanya-tanya ke mana duit pergi.', 'Upload a statement and check it line by line. No more wondering where the money went.'],
    ['tour-4-akaun.webp', 'Akaun', 'Accounting', 'Laporan siap, akauntan pun senang', 'Reports ready, easy for your accountant too', 'Untung rugi, kunci kira-kira dan aliran tunai terus dikira. Eksport untuk akauntan bila perlu.', 'Profit and loss, balance sheet and cash flow, calculated for you. Export for your accountant when needed.'],
    ['tour-5-einvois.webp', 'e-Invois', 'e-Invoice', 'Urus e-Invois tanpa pening', 'Handle e-Invoice without the headache', 'Jualan yang tak minta e-Invois dikumpul untuk laporan bulanan ke LHDN.', 'Sales without an e-Invoice request are gathered for the monthly LHDN report.'],
];
?>
<section class="tour-section" id="tour-resitku-biz" aria-labelledby="tour-heading">
  <div class="tour-stick">
    <header class="tour-header">
      <p class="tour-eyebrow" data-ms="Dalam Resitku Biz" data-en="Inside Resitku Biz">Dalam Resitku Biz</p>
      <h2 class="tour-title" id="tour-heading" data-ms="Satu sistem. <em>Semua yang bisnes anda perlukan.</em>" data-en="One system. <em>Everything your business needs.</em>">Satu sistem. <em>Semua yang bisnes anda perlukan.</em></h2>
    </header>
    <div class="tour-layout">
      <ol class="tour-steps">
        <?php foreach ($steps as $i => $step) :
          $alt_ms = 'Paparan ' . $step[1] . ' appvolusi dengan data contoh.';
          $alt_en = 'appvolusi ' . $step[2] . ' interface with sample data.';
        ?>
        <li class="tour-step">
          <h3 class="tour-step-heading">
            <button class="tour-button" type="button" aria-expanded="true" aria-controls="tour-panel-<?php echo $i; ?>">
              <span class="tour-number" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
              <span class="tour-button-copy">
                <span class="tour-label" data-ms="<?php echo esc_attr($step[1]); ?>" data-en="<?php echo esc_attr($step[2]); ?>"><?php echo esc_html($step[1]); ?></span>
                <span class="tour-step-title" data-ms="<?php echo esc_attr($step[3]); ?>" data-en="<?php echo esc_attr($step[4]); ?>"><?php echo esc_html($step[3]); ?></span>
              </span>
            </button>
          </h3>
          <div class="tour-panel" id="tour-panel-<?php echo $i; ?>">
            <p class="tour-description" data-ms="<?php echo esc_attr($step[5]); ?>" data-en="<?php echo esc_attr($step[6]); ?>"><?php echo esc_html($step[5]); ?></p>
            <img class="tour-card-image" src="<?php echo esc_url(get_theme_file_uri('assets/' . $step[0])); ?>" width="1600" height="1000" loading="lazy" decoding="async" alt="<?php echo esc_attr($alt_ms); ?>" data-alt-ms="<?php echo esc_attr($alt_ms); ?>" data-alt-en="<?php echo esc_attr($alt_en); ?>">
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
      <div class="tour-laptop">
        <div class="tour-base" aria-hidden="true"><img class="tour-frame" src="<?php echo esc_url(get_theme_file_uri('assets/biz-laptop-frame.jpg')); ?>" width="736" height="736" loading="lazy" decoding="async" alt=""></div>
        <div class="tour-lid">
          <img class="tour-frame" src="<?php echo esc_url(get_theme_file_uri('assets/biz-laptop-frame.jpg')); ?>" width="736" height="736" loading="lazy" decoding="async" alt="">
          <div class="tour-screen">
            <?php foreach ($steps as $step) :
              $alt_ms = 'Paparan ' . $step[1] . ' appvolusi dengan data contoh.';
              $alt_en = 'appvolusi ' . $step[2] . ' interface with sample data.';
            ?>
            <img class="tour-image" src="<?php echo esc_url(get_theme_file_uri('assets/' . $step[0])); ?>" width="1600" height="1000" loading="lazy" decoding="async" alt="<?php echo esc_attr($alt_ms); ?>" data-alt-ms="<?php echo esc_attr($alt_ms); ?>" data-alt-en="<?php echo esc_attr($alt_en); ?>">
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <p class="tour-note" data-ms="Paparan appvolusi menggunakan data contoh." data-en="The appvolusi screens use sample data.">Paparan appvolusi menggunakan data contoh.</p>
  </div>
</section>

