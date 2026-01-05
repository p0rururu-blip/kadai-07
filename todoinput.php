<?php



?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOリスト MySQL版「todo「新規」入力画面」</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>


<body>

    <?php include 'header.html'; ?>

    <main>
        <section class="text-gray-600 body-font">
            <form method="POST" action="todoinsert.php">
                <div class="container px-1 py-5 mx-auto flex flex-wrap items-center">
                    <div class="xl:w-1/2">
                        <table class="border-collapse">
                            <tr>
                                <td class="bg-orange-200 rounded-lg p-1 m-1 text-center font-bold" colspan="6">todo「新規」入力画面</td>
                            </tr>
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">登録日</td>
                                <td colspan="3" class="bg-gray-200 rounded-lg p-1 m-1">Todo内容</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">Todo期限</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">済</td>
                            </tr>
                            <tr>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="tododate" value=""
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td colspan="3" class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="todotext"
                                        size="40" value=""
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="todolimit"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="todosumi" value="0">
                                    <input type="checkbox" name="todosumi" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テンプレ化</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テンプレタイトル</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テーマカラー</td>
                                <td colspan="3" class="bg-gray-200 rounded-lg p-1 m-1">担当者</td>
                            </tr>
                            <tr>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="templck" value="0">
                                    <input type="checkbox" name="templck" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="temptext" size="15"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="color" name="todocolor"
                                        class="bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td colspan="3" class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="tantou"
                                        size="15" class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6" class="bg-gray-200 p-1 m-1">説明欄</td>
                            </tr>
                            <td colspan="6" class="bg-blue-100 rounded-lg p-1 m-1"><textarea name="tododetail"
                                    id="tododetail"
                                    class="clr bg-blue-50 rounded-lg h-42 w-150 p-3 m-1 hover:scale-120 hover:bg-red-100"></textarea>
                            </td>
                        </table>
                    </div>


                    <div class="xl:w-1/2 rounded-lg">
                        <table class="border-collapse">
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">項番</td>
                                <td class="bg-gray-200 w-106 rounded-lg p-1 m-1">内容記入欄</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">期限欄</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">済</td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">1</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[1]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[1]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[1]" value="0">
                                    <input type="checkbox" name="meisumi[1]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">2</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[2]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[2]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[2]" value="0">
                                    <input type="checkbox" name="meisumi[2]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">3</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[3]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[3]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[3]" value="0">
                                    <input type="checkbox" name="meisumi[3]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">4</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[4]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[4]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[4]" value="0">
                                    <input type="checkbox" name="meisumi[4]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">5</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[5]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[5]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[5]" value="0">
                                    <input type="checkbox" name="meisumi[5]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">6</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[6]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[6]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[6]" value="0">
                                    <input type="checkbox" name="meisumi[6]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">7</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[7]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[7]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[7]" value="0">
                                    <input type="checkbox" name="meisumi[7]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">8</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[8]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[8]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[8]" value="0">
                                    <input type="checkbox" name="meisumi[8]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">9</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[9]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[9]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[9]" value="0">
                                    <input type="checkbox" name="meisumi[9]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-blue-200 rounded-lg p-1 m-1">10</td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[10]" size="30"
                                        class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[10]"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="meisumi[10]" value="0">
                                    <input type="checkbox" name="meisumi[10]" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" class="bg-orange-200 rounded-lg p-1 m-1 text-center font-bold hover:scale-120 hover:bg-orange-300"> <input type="submit"></td>
                            </tr>

                        </table>
                    </div>
                </div>
            </form>
        </section>

        <section class="text-gray-600 body-font flex justify-between">

            <table class="bg-green-200 h-10 rounded-lg content-center ml-60">
                <tr>
                    <td><button onclick="location.href='todolist.php'" class="tolink w-50 bg-green-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-green-300">todo一覧へ</button></td>
                    <td><button onclick="location.href='index.php'" class="tolink w-50 bg-green-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-green-300">indexへ</button></td>
                </tr>

            </table>

            </div>

        </section>


    </main>

    <?php include 'footer.html'; ?>

</body>


<script>



</script>


</html>