Imports System.Net
Imports System.IO



Public Class Form1

    Private Sub Form1_Load(ByVal sender As System.Object, ByVal e As System.EventArgs) Handles MyBase.Load



    End Sub

    Private Sub Button1_Click(ByVal sender As System.Object, ByVal e As System.EventArgs) Handles Button1.Click
        ListBox1.Items.Clear()

        Dim listefichier As String() = Directory.GetFiles(TextBox1.Text)
        For Each dossier As String In listefichier

            Dim monStreamReader As StreamReader = New StreamReader(dossier)
            Dim ligne As String
            ligne = monStreamReader.ReadLine()

            monStreamReader.Close()



            Dim ping As String
            ping = My.Computer.Network.Ping(ligne)



            ListBox1.Items.Add(ligne + "                                                                          " & ping)

            Dim fichier As String

            fichier = TextBox1.Text & "\statut\" & ligne & "statut"
            Dim sw As New StreamWriter(fichier)
            sw.WriteLine(ligne)
            sw.WriteLine(ping)
            sw.Close()



        Next





    End Sub







    Private Sub Form1_Resize(ByVal sender As Object, ByVal e As System.EventArgs) Handles Me.Resize
        Dim f As Form = sender

        If f.WindowState = FormWindowState.Minimized Then
            Me.Hide()
            NotifyIcon1.Visible = True

        End If
    End Sub

    Private Sub NotifyIcon1_MouseDoubleClick(ByVal sender As System.Object, ByVal e As System.Windows.Forms.MouseEventArgs) Handles NotifyIcon1.MouseDoubleClick
        Me.Show()
        Me.WindowState = FormWindowState.Normal
        NotifyIcon1.Visible = False

    End Sub


    Private Sub Timer1_Tick(ByVal sender As System.Object, ByVal e As System.EventArgs) Handles Timer1.Tick
        ListBox1.Items.Clear()
        Try
            Dim listefichier As String() = Directory.GetFiles(TextBox1.Text)
            For Each dossier As String In listefichier

                Dim monStreamReader As StreamReader = New StreamReader(dossier)
                Dim ligne As String
                ligne = monStreamReader.ReadLine()

                monStreamReader.Close()



                Dim ping As String
                ping = My.Computer.Network.Ping(ligne)



                ListBox1.Items.Add(ligne + "                                                                          " & ping)

                Dim fichier As String

                fichier = TextBox1.Text & "\statut\" & ligne & "statut"
                Dim sw As New StreamWriter(fichier)
                sw.WriteLine(ligne)
                sw.WriteLine(ping)
                sw.Close()



            Next
        Catch
            MsgBox("Chemin reseau inccorect ! ")
        End Try

    End Sub
End Class
