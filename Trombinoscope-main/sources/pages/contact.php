<?php include_once '../partials/header.php'; ?>
<link rel="stylesheet" href="../../assets/css/footer.css">
</body>
</body>
</body>

<body>

    <div class="container">

        <div class="contact-grid">
            <div class="info-section">
                <h3>Nos Coordonnées</h3>
                <p><strong>Centre administratif :</strong><br>
                    Rue Robert Schuman<br>
                    60610 LACROIX SAINT OUEN</p>

                <p><strong>Siège social (NOVEI) :</strong><br>
                    25 rue du Maréchal Foch<br>
                    78000 VERSAILLES</p>
            </div>
            <div class="form-section">
                <h3>Envoyez-nous un message</h3>
                <form action="../pages/home.php" method="POST">
                    <div class="form-group">
                        <label for="nom">Nom & Prénom</label>
                        /* voir pour mettre les verif php */
                        <input type="text" id="nom" name="nom" placeholder="Ex: Eloan Anscutter" required> 
                    </div>

                    <div class="form-group">
                        <label for="niveau">Votre Niveau</label>
                        <select id="niveau" name="niveau">
                            <option value="B1">Bachelor 1 (B1)</option>
                            <option value="B2">Bachelor 2 (B2)</option>
                            <option value="B3">Bachelor 3 (B3)</option>
                            <option value="M1">Master 1 (M1)</option>
                            <option value="M2">Master 2 (M2)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sujet">Sujet de la demande</label>
                        <select id="sujet" name="sujet">
                            <option value="photo">Problème d'upload photo</option>
                            <option value="quote">Modification de la Senior Quote</option>
                            <option value="technique">Bug technique (SQL/PHP)</option>
                            <option value="autre">Autre demande</option>
                        </select>
                    </div>

                    <div class="form-group">
                        /* same ici */
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                    </div>

                    <button type="submit">Envoyer la demande</button>
                </form>
            </div>
        </div>

        <?php include_once '../partials/footer.php'; ?>