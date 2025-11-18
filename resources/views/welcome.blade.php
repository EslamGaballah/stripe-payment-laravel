<html>
    <head>
        <title>
            test srtipe page
        </title>
    </head>
    <body>
        <form action="/payment" method="post">
            @csrf
            <button type="submit">
                CheckOut payment
            </button>
        </form>
         <form action="/create_stripe_product" method="post">
            @csrf
            <button type="submit">
              create stripe product
            </button>
        </form>
         <form action="/subscription" method="post">
            @csrf
            <button type="submit">
                CheckOut subscription
            </button>
        </form>
         <form action="/setup" method="post">
            @csrf
            <button type="submit">
                CheckOut setup
            </button>
        </form>
    </body>
</html>