-- Tabla para registrar detalles de pagos realizados por Yape
CREATE TABLE IF NOT EXISTS pago_yape (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idPago INT NOT NULL,
    celular VARCHAR(9) NOT NULL,
    codigo VARCHAR(10) NOT NULL,
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pago_yape_pago
        FOREIGN KEY (idPago) REFERENCES pago(idPago)
        ON DELETE CASCADE
);
