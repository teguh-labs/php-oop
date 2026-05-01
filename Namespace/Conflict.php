<?php

namespace Data\One {
    class Conflict {
        function sayHello(): void {
            echo "Hello dari Class conflict data one". PHP_EOL;
        }
    }

    class Sample{ }

    class Dummy{ }
}

namespace Data\Two {
    class Conflict {
        function sayHello(): void {
            echo "Hello dari Class conflict data two". PHP_EOL;
        }
    }
}
