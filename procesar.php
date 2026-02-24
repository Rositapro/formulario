<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Envío</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card custom-card shadow-lg bg-white p-4">
                    <h3 class="text-center text-dark mb-4">
                        <i class="bi bi-check-all text-success"></i> Datos Procesados
                    </h3>
                    
                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="bi bi-tag"></i> Campo</th>
                                    <th><i class="bi bi-info-circle"></i> Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($_POST as $key => $value) {
                                    $safe_val = htmlspecialchars($value);
                                    echo "<tr>
                                            <td class='fw-bold text-primary text-uppercase'>$key</td>
                                            <td>$safe_val</td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="index.html" class="btn btn-dark"><i class="bi bi-arrow-left"></i> Regresar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>