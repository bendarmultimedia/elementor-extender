    <div id="mp-elementor-extender-settings-page" class="wrap mp-flex-row">
        <div class="">
            <div class="dashboard-mp-logo"></div>

            <h1 class="extension-title"><?php _e('MP Elementor Extender', $this->textDomain) ?></h1>
            <h2><?php _e('Plugin settings', $this->textDomain) ?></h2>

            <p>
                <?php _e("Here you can customize options for our plugin.", $this->textDomain) ?>

            </p>
            <form method="post" action="options.php">
                <?php
                do_settings_sections('mp-elementor-extender');

                settings_fields('mp_ex_settings');

                submit_button();
                ?>
            </form>
            <div>
                <hr>
                <p>Sprawdź naszą ofertę:</p>
                <a href="https://multiprojekt.pl/biuletyn"
                   target="_blank" rel="noopener noreferrer"
                   data-auth="NotApplicable">
                    <img data-imagetype="External" src="https://www.multiprojekt.pl/stopka" alt="Banner" width="513" height="103">
                </a>
            </div>
        </div>

    </div>