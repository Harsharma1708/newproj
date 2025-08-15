<style>
.error-code {
    color: #cda274;
    font: 250px/1 'DM Serif Display', serif;
}

@media (max-width: 991px) {
    .error-code {
        font-size: 40px;
    }
}

.error-container {
    display: flex;
    flex-direction: column;
    padding: 0 17px;
}

.error-content {
    display: flex;
    width: 100%;
    flex-direction: column;
}

@media (max-width: 991px) {
    .error-content {
        max-width: 100%;
    }
}

.header {
    display: flex;
    width: 100%;
    align-items: center;
    gap: 40px 415px;
    color: #292f36;
    text-align: center;
    justify-content: center;
    flex-wrap: wrap;
    font: 500 20px/1 Jost, sans-serif;
}

@media (max-width: 991px) {
    .header {
        max-width: 100%;
        white-space: normal;
    }
}

.logo {
    aspect-ratio: 4.24;
    object-fit: contain;
    object-position: center;
    width: 263px;
    border-radius: 56px;
    align-self: stretch;
    min-width: 240px;
    margin: auto 0;
}

.nav-menu {
    align-self: stretch;
    display: flex;
    min-width: 240px;
    align-items: start;
    gap: 33px;
    justify-content: start;
    flex-wrap: wrap;
    margin: auto 0;
}

@media (max-width: 991px) {
    .nav-menu {
        max-width: 100%;
        white-space: normal;
    }
}

.main-content {
    border-radius: 0;
    margin-top: 190px;
    max-width: 100%;
    width: 1406px;
}

@media (max-width: 991px) {
    .main-content {
        margin-top: 40px;
    }
}

.error-layout {
    gap: 20px;
    display: flex;
}

@media (max-width: 991px) {
    .error-layout {
        flex-direction: column;
        align-items: stretch;
        gap: 0;
    }
}

.image-column {
    display: flex;
    flex-direction: column;
    line-height: normal;
    width: 58%;
    margin-left: 0;
}

@media (max-width: 991px) {
    .image-column {
        width: 100%;
    }
}

.error-image {
    aspect-ratio: 1.18;
    object-fit: contain;
    object-position: center;
    width: 100%;
    border-radius: 0 0 400px 0;
    margin-top: -18px;
}

@media (max-width: 991px) {
    .error-image {
        max-width: 100%;
        margin-top: 40px;
    }
}

.text-column {
    display: flex;
    flex-direction: column;
    line-height: normal;
    width: 42%;
    margin-left: 20px;
}

@media (max-width: 991px) {
    .text-column {
        width: 100%;
    }
}

.error-text-container {
    display: flex;
    margin-top: 454px;
    flex-grow: 1;
    flex-direction: column;
}

@media (max-width: 991px) {
    .error-text-container {
        max-width: 100%;
        margin-top: 40px;
    }
}

.error-message {
    display: flex;
    max-width: 100%;
    width: 569px;
    flex-direction: column;
    font-family: 'DM Serif Display', sans-serif;
    font-weight: 400;
}

.error-description {
    color: #292f36;
    font-size: 35px;
    line-height: 53px;
    letter-spacing: 0.35px;
    margin-top: 15px;
}

@media (max-width: 991px) {
    .error-description {
        max-width: 100%;
    }
}

.home-button {
    border-radius: 18px;
    background-color: #292f36;
    box-shadow: 0 10px 20px rgba(192, 192, 192, 0.35);
    align-self: start;
    display: flex;
    margin-top: 23px;
    flex-direction: column;
    align-items: center;
    color: #fff;
    text-align: center;
    letter-spacing: 0.36px;
    justify-content: center;
    padding: 26px 54px;
    font: 600 18px/1 Jost, sans-serif;
}

@media (max-width: 991px) {
    .home-button {
        padding: 0 20px;
    }
}

.button-content {
    display: flex;
    align-items: center;
    gap: 9px;
    justify-content: center;
}

.button-text {
    align-self: stretch;
    margin: auto 0;
}

.button-icon {
    aspect-ratio: 1.15;
    object-fit: contain;
    object-position: center;
    width: 15px;
    align-self: stretch;
    margin: auto 0;
}

.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>

<section class="error-container">
    <div class="error-content">
        <header class="header">
            <img loading="lazy" src="https://cdn.builder.io/api/v1/image/assets/TEMP/e63281a4c34ca889ae4a7e44d18a7a25a9df0a35f77c5062923cd13929f5c69b?placeholderIfAbsent=true&apiKey=71bf965984bf44b192b7c4012a094eda" class="logo" alt="Company logo" />
            <nav class="nav-menu">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#partners">Partners</a>
                <a href="#team">Team</a>
                <a href="#contact">Contact</a>
            </nav>
        </header>
        <main class="main-content">
            <div class="error-layout">
                <div class="image-column">
                    <img loading="lazy" src="https://cdn.builder.io/api/v1/image/assets/TEMP/859bd29eee4369b1ace225f1f7e4d46799d20c5b5c0341a9ac32a4688337acdc?placeholderIfAbsent=true&apiKey=71bf965984bf44b192b7c4012a094eda" class="error-image" alt="404 Error Illustration" />
                </div>
                <div class="text-column">
                    <div class="error-text-container">
                        <div class="error-message">
                            <h1 class="error-code">404</h1>
                            <p class="error-description">We are sorry, but the page you requested was not found</p>
                        </div>
                        <a href="#" class="home-button" role="button">
                            <span class="button-content">
                                <span class="button-text">Back To Home</span>
                                <img loading="lazy" src="https://cdn.builder.io/api/v1/image/assets/TEMP/74179c95dd6017c9daec9c03a19727800d3ba9b6578fd5fc68e1e8d45206831e?placeholderIfAbsent=true&apiKey=71bf965984bf44b192b7c4012a094eda" class="button-icon" alt="" />
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>