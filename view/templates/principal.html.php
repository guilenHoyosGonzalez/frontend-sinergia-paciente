<div class="container">

    <div style="margin: 309x;">
        <h3>Login</h3>
       <form class="form-horizontal" method="POST" id="matenimiento"
        action="<?php echo crearUrl('users', 'users', 'login') ?>">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Ingresar</button>
        </form>


    </div>

</div>