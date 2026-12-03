
<?php
function page_footer($role = 'public')
{
    ?>
        </main>

        <?php if ($role === 'admin'): ?>
            </div>
        </div>
        <?php endif; ?>

        <script src="<?= BASE_URL ?>assets/js/app.js"></script>
    </body>
    </html>
    <?php
}
