object Modulo: TModulo
  Height = 588
  Width = 644
  object conexao: TUniConnection
    ProviderName = 'MySQL'
    Port = 3306
    Database = 'sysschedules'
    Username = 'root'
    Server = 'localhost'
    Connected = True
    Left = 92
    Top = 72
  end
  object provider: TMySQLUniProvider
    Left = 153
    Top = 72
  end
  object transaction: TUniTransaction
    DefaultConnection = conexao
    Left = 219
    Top = 72
  end
  object SQLOff: TUniSQL
    Connection = conexao
    Left = 283
    Top = 72
  end
  object Processos: TUniStoredProc
    Connection = conexao
    Left = 344
    Top = 72
  end
  object uqUsuarios: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from usuarios;')
    Active = True
    Left = 112
    Top = 200
  end
  object udsUsuarios: TUniDataSource
    DataSet = uqUsuarios
    Left = 112
    Top = 272
  end
  object uqContatos: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from contatos;')
    Active = True
    Left = 208
    Top = 200
  end
  object udsContatos: TUniDataSource
    DataSet = uqContatos
    Left = 208
    Top = 272
  end
end
