using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Data.SqlClient;
using System.Windows.Forms;
using System.Configuration;

namespace SisBecas
{
    public partial class Form1 : Form
    {
        string cadena = System.Configuration.ConfigurationManager.ConnectionStrings["MiCadena"].ConnectionString;

        public Form1()
        {
            InitializeComponent();
        }

        private void toolStripMenuItem1_Click(object sender, EventArgs e)
        {

        }

        private void textBox2_TextChanged(object sender, EventArgs e)
        {

        }

        private void Form1_Load(object sender, EventArgs e)
        {
            using (SqlConnection conn = new SqlConnection(cadena))
            {
                string query = "SELECT id_tipo, nombre + ' — $' + CAST(monto_mensual AS VARCHAR) + '/mes' AS display FROM tipos_beca WHERE activo = 1";
                SqlDataAdapter da = new SqlDataAdapter(query, conn);
                DataTable dt = new DataTable();
                da.Fill(dt);

                cmbTipoBeca.DataSource = dt;
                cmbTipoBeca.DisplayMember = "display";
                cmbTipoBeca.ValueMember = "id_tipo";
            }
        }

        private void btnGuardar_Click(object sender, EventArgs e)
        {
            using (SqlConnection conn = new SqlConnection(cadena))
            {
                string query = @"INSERT INTO aspirantes (dui, nombres, apellidos, fecha_nacimiento, sexo, telefono, correo, institucion_estudio, promedio, ingreso_familiar, id_tipo) 
                         VALUES (@dui, @nombres, @apellidos, @nacimiento, @sexo, @tel, @correo, @inst, @prom, @ing, @idTipo)";

                SqlCommand cmd = new SqlCommand(query, conn);
                cmd.Parameters.AddWithValue("@dui", txtDui.Text);
                cmd.Parameters.AddWithValue("@nombres", txtNombres.Text);
                cmd.Parameters.AddWithValue("@apellidos", txtApellidos.Text);
                cmd.Parameters.AddWithValue("@nacimiento", dtpNacimiento.Value);
                cmd.Parameters.AddWithValue("@sexo", rbFemenino.Checked ? "F" : "M");
                cmd.Parameters.AddWithValue("@tel", txtTelefono.Text);
                cmd.Parameters.AddWithValue("@correo", txtCorreo.Text);
                cmd.Parameters.AddWithValue("@inst", txtInstitucion.Text);
                cmd.Parameters.AddWithValue("@prom", decimal.Parse(txtPromedio.Text));
                cmd.Parameters.AddWithValue("@ing", decimal.Parse(txtIngreso.Text));
                cmd.Parameters.AddWithValue("@idTipo", cmbTipoBeca.SelectedValue);

                try
                {
                    conn.Open();
                    cmd.ExecuteNonQuery();
                    MessageBox.Show("Aspirante registrado correctamente.");
                }
                catch (Exception ex)
                {
                    MessageBox.Show("Error: " + ex.Message);
                }
            }
        }

        private void LimpiarFormulario()
        {
            txtDui.Clear();
            txtNombres.Clear();
            txtApellidos.Clear();
            txtTelefono.Clear();
            txtCorreo.Clear();
            txtInstitucion.Clear();
            txtPromedio.Clear();
            txtIngreso.Clear();

            rbMasculino.Checked = true;

            if (cmbTipoBeca.Items.Count > 0)
                cmbTipoBeca.SelectedIndex = 0;

            dtpNacimiento.Value = DateTime.Now;

            txtDui.Focus();
        }

        private void btnLimpiar_Click(object sender, EventArgs e)
        {
            LimpiarFormulario();
        }

        private void btnCancelar_Click(object sender, EventArgs e)
        {
            this.Close();
        }
    }
}
